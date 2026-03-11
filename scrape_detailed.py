import urllib.request
from bs4 import BeautifulSoup
import re

urls = [
    'https://trimbakeshwartrust.com/about-us',
    'https://trimbakeshwartrust.com/history'
]

output = ""

for url in urls:
    try:
        req = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0'})
        html = urllib.request.urlopen(req).read()
        soup = BeautifulSoup(html, 'html.parser')
        
        # Try finding main content areas
        main_content = soup.find('div', class_='container') or soup.body
        
        text = main_content.get_text(separator=' ', strip=True)
        text = re.sub(r'\s+', ' ', text)
        
        output += f"--- {url} ---\n{text}\n\n"
    except Exception as e:
        output += f"Failed {url}: {e}\n"

with open('scraped_pages.txt', 'w', encoding='utf-8') as f:
    f.write(output)

print("Done")
