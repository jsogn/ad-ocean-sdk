# -*- coding: utf-8 -*-

from bs4 import BeautifulSoup
import json
import requests

from selenium import webdriver
from selenium.webdriver.chrome.options import Options
from selenium.webdriver.chrome.service import Service
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
from webdriver_manager.chrome import ChromeDriverManager
import time
import sys
import os
import subprocess

ROOT_DIR = os.path.abspath(os.path.join(os.path.dirname(__file__), '..', '..'))
SCRIPT_DIR = os.path.join(ROOT_DIR, 'script')
DOC_JSON_PATH = os.path.join(ROOT_DIR, 'doc.json')
GEN_API_SCRIPT = os.path.join(SCRIPT_DIR, 'dev', 'gen_api.sh')


class ParamsProcessor:
    def process(self, param_rows):
        pass


class TableContainerProcessor(ParamsProcessor):
    def process(self, param_rows):
        return process_params(param_rows, {'name': 'td'})


class ApiTableProcessor(ParamsProcessor):
    def process(self, param_rows):
        return process_params(param_rows, {'class_': 'col'})


def get_html_content(url):
    driver = None
    try:
        options = Options()
        options.headless = True
        options.add_argument('--no-sandbox')
        options.add_argument('--disable-dev-shm-usage')
        options.add_argument('--disable-gpu')

        # webdriver_manager 自动匹配 Chrome 版本，如果下载失败则回退到系统 chromedriver
        try:
            service = Service(ChromeDriverManager().install())
        except Exception:
            service = Service('/opt/homebrew/bin/chromedriver')

        driver = webdriver.Chrome(service=service, options=options)
        driver.set_page_load_timeout(30)

        driver.get(url)
        wait = WebDriverWait(driver, 10)
        wait.until(EC.presence_of_element_located((By.TAG_NAME, 'body')))
        time.sleep(5)

        return driver.page_source
    except Exception as e:
        print("出现错误:", e)
        sys.exit(1)
    finally:
        if driver is not None:
            driver.quit()


def process_params(param_rows, cell_type_dict):
    levelMap = {}
    params = {}
    for row in param_rows[1:]:
        # 跳过页面 CSS 隐藏的行（如仅特定账户类型可见的字段）
        if 'display: none' in (row.get('style') or ''):
            continue

        cells = row.find_all(**cell_type_dict)

        if not cells:
            continue

        param_name = cells[0].find('p').text.strip().replace(' ', '').replace('必填', '').replace('条件', '')
        param_type = cells[1].find('p').text.strip()
        param_desc = cells[2].text.strip().replace(' ', '')

        if '废弃' in param_name:
            continue

        node = {
            'type': param_type,
            'description': param_desc,
            'level': 0,
            'children': {}
        }

        is_sub = cells[0].find(attrs={"data-level": True})
        if is_sub is None:
            is_sub = row.has_attr("data-level") and row

        level = 0
        if is_sub is not None and is_sub is not False:
            level = int(is_sub.get('data-level'))
            node['level'] = level

        if is_sub is not None and level > 0:
            levelMap[level] = node

            if levelMap.get(level - 1) is not None:
                levelMap[level - 1]['children'][param_name] = node
        else:
            levelMap = {0: node}
            if param_name == 'date':
                param_name = 'data'
            params[param_name] = node
    return params


print('采集地址：', sys.argv[1])

html = get_html_content(sys.argv[1])
if html is None:
    exit('无法获取页面内容')

# 使用BeautifulSoup解析HTML
soup = BeautifulSoup(html, 'html.parser')

title_tag = soup.find('h1') or soup.find(class_='qz-editor-render-title')
if title_tag is None:
    exit('无法找到页面标题，页面结构可能已变化')
title = title_tag.text.strip()
print(title)
# 提取请求地址
address_tag = soup.find(string="请求地址")
if address_tag is None:
    exit('无法找到请求地址，页面结构可能已变化')
# 获取紧随其后的 p 标签，提取其直接文本内容（即 API URL，排除 <a> 标签中的文本如"可视化调试"）
p_tag = address_tag.find_next('p')
# 先尝试从第一个 <a> 标签中获取 URL（某些页面 URL 仅存在于 <a> 中）
# 但排除"可视化调试"等工具链接，它们不是真实 API 地址
first_a = p_tag.find('a')
if first_a and first_a.get('href') and 'visual_debug' not in first_a['href']:
    request_url = first_a['href'].strip()
else:
    for a_tag in p_tag.find_all('a'):
        a_tag.extract()
    request_url = p_tag.text.strip()

if not request_url:
    exit('无法提取请求地址，页面结构可能已变化')

# 兼容新版文档页：正文中"请求地址"文本可能与 URL 粘连，且 URL 应包含 open_api 路径
if 'open_api' not in request_url:
    # 在文本中查找 open_api 路径（如 https://api.oceanengine.com/open_api/v3.0/...）
    import re
    open_api_match = re.search(r'https?://[^\s]+?/open_api/[^\s]*', request_url)
    if open_api_match:
        request_url = open_api_match.group(0).strip()
    else:
        exit('无法提取请求地址，页面结构可能已变化')

# 提取请求方式
request_tag = soup.find(string="请求方法") or soup.find(string="请求方式")
if request_tag is None:
    exit('无法找到请求方法，页面结构可能已变化')
request_method = request_tag.find_next('p').find('strong')

if request_method is None:
    request_method = request_tag.find_next('p').text.strip()
else:
    request_method = request_tag.find_next('p').find('strong').text.strip()

request_method = request_method.replace('Query-String', '').replace('Request-Query', '').replace('Request-Body', '').strip()

# 提取请求参数
request_params = {}
params_table_tag = soup.find(string='请求参数')
if params_table_tag is not None:
    params_table = params_table_tag.find_next(class_='table-container') and params_table_tag.find_next(class_='table-container').find('table')
    if params_table is not None:
        param_rows = params_table.find_all('tr')
        processor = TableContainerProcessor()
        request_params = processor.process(param_rows)

    params_table = params_table_tag.find_next(class_='api-table')
    if params_table is not None:
        param_rows = params_table.find_all(class_='row')
        processor = ApiTableProcessor()
        request_params = processor.process(param_rows)

# 提取应答参数
response_params = {}
params_table_tag = soup.find(string='应答字段')

if params_table_tag is None:
    params_table_tag = soup.find(string='应答参数')

if params_table_tag is not None:
    params_table = params_table_tag.find_next(class_='table-container') and params_table_tag.find_next(class_='table-container').find('table')
    if params_table is not None:
        param_rows = params_table.find_all('tr')
        processor = TableContainerProcessor()
        response_params = processor.process(param_rows)

    params_table = params_table_tag.find_next(class_='api-table')
    if params_table is not None:
        param_rows = params_table.find_all('section')
        processor = ApiTableProcessor()
        response_params = processor.process(param_rows)

if "data" not in response_params:
    # 键不存在，添加键和值
    response_params["data"] = {
        'type': 'object',
        'description': '返回数据',
        'level': 0,
        'children': {}
    }
# 将提取的信息转换为JSON格式
data = {
    'request_title': title,
    'request_doc': sys.argv[1],
    'request_url': request_url,
    'request_method': request_method,
    'request_params': request_params,
    'response_params': response_params
}
json_data = json.dumps(data, indent=4, ensure_ascii=False)

with open(DOC_JSON_PATH, "w") as file:
    file.write(json_data)

if len(sys.argv) < 3 or not sys.argv[2]:
    exit('gen code path not valid')

# 运行命令
result = subprocess.run(
    ['php', './gen_code_template.php', sys.argv[2]],
    cwd=SCRIPT_DIR,
)
if result.returncode != 0:
    print("生成命令执行失败")
    sys.exit(result.returncode)
print("生成模版命令执行成功")

result = subprocess.run(['sh', GEN_API_SCRIPT], cwd=SCRIPT_DIR)
if result.returncode != 0:
    print("生成接口配置失败")
    sys.exit(result.returncode)
