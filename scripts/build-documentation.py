import json
from pathlib import Path

from docx import Document
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.shared import Inches, Pt, RGBColor
from PIL import Image

ROOT = Path(__file__).resolve().parents[1]
DOCS = ROOT / 'docs'
doc = Document()
section = doc.sections[0]
section.page_width = Inches(8.5)
section.page_height = Inches(11)
section.top_margin = section.bottom_margin = Inches(1)
section.left_margin = section.right_margin = Inches(1)

for name in ['Normal', 'Title', 'Heading 1', 'Heading 2', 'Caption', 'Header', 'Footer']:
    style = doc.styles[name]
    style.font.name = 'Times New Roman'
    style.font.color.rgb = RGBColor(0, 0, 0)
    fonts = style.element.get_or_add_rPr().get_or_add_rFonts()
    for attribute in list(fonts.attrib):
        if 'Theme' in attribute:
            del fonts.attrib[attribute]
    for attribute in ['ascii', 'hAnsi', 'eastAsia', 'cs']:
        fonts.set(qn('w:' + attribute), 'Times New Roman')
    style.paragraph_format.space_after = Pt(6)
    style.paragraph_format.line_spacing = 1.1

doc.styles['Normal'].font.size = Pt(12)
doc.styles['Title'].font.size = Pt(18)
doc.styles['Heading 1'].font.size = Pt(15)
doc.styles['Heading 1'].paragraph_format.space_before = Pt(12)
doc.styles['Heading 2'].font.size = Pt(13)
doc.styles['Caption'].font.size = Pt(10)
doc.styles['Caption'].font.bold = False
doc.styles['Caption'].font.italic = False
for border in doc.styles['Title'].element.xpath('./w:pPr/w:pBdr/w:bottom'):
    border.set(qn('w:val'), 'nil')

header = section.header.paragraphs[0]
header.text = 'TokAPedia project documentation'
header.runs[0].font.size = Pt(10)
footer = section.footer.paragraphs[0]
footer.alignment = WD_ALIGN_PARAGRAPH.CENTER
field = OxmlElement('w:fldSimple')
field.set(qn('w:instr'), 'PAGE')
footer._p.append(field)


def paragraph(text):
    return doc.add_paragraph(text)


def hyperlink(text, url):
    p = doc.add_paragraph()
    link = OxmlElement('w:hyperlink')
    rid = p.part.relate_to(url, 'http://schemas.openxmlformats.org/officeDocument/2006/relationships/hyperlink', is_external=True)
    link.set(qn('r:id'), rid)
    run = OxmlElement('w:r')
    props = OxmlElement('w:rPr')
    color = OxmlElement('w:color')
    color.set(qn('w:val'), '157347')
    props.append(color)
    underline = OxmlElement('w:u')
    underline.set(qn('w:val'), 'single')
    props.append(underline)
    run.append(props)
    node = OxmlElement('w:t')
    node.text = text
    run.append(node)
    link.append(run)
    p._p.append(link)


def table(headers, rows):
    t = doc.add_table(rows=1, cols=len(headers))
    t.style = 'Table Grid'
    t.autofit = False
    widths = [1, 5.5] if headers[0] == 'Role' and len(headers) == 2 else ([1, 3.3, 2.2] if len(headers) == 3 else [3.25, 3.25])
    for column, width in zip(t.columns, widths):
        column.width = Inches(width)
    borders = OxmlElement('w:tblBorders')
    for edge in ['top', 'left', 'bottom', 'right', 'insideH', 'insideV']:
        border = OxmlElement('w:' + edge)
        border.set(qn('w:val'), 'single')
        border.set(qn('w:sz'), '4')
        border.set(qn('w:color'), 'D9D9D9')
        borders.append(border)
    t._tbl.tblPr.append(borders)
    for cell, text in zip(t.rows[0].cells, headers):
        cell.text = text
        for run in cell.paragraphs[0].runs:
            run.bold = True
        shading = OxmlElement('w:shd')
        shading.set(qn('w:fill'), 'EEEEEE')
        cell._tc.get_or_add_tcPr().append(shading)
    repeat = OxmlElement('w:tblHeader')
    t.rows[0]._tr.get_or_add_trPr().append(repeat)
    for row in rows:
        for cell, text in zip(t.add_row().cells, row):
            cell.text = str(text)
    for row in t.rows:
        for cell, width in zip(row.cells, widths):
            cell.width = Inches(width)
            for p in cell.paragraphs:
                p.paragraph_format.space_after = Pt(4)
                for run in p.runs:
                    run.font.size = Pt(10)
    return t


def new_page(title):
    doc.add_page_break()
    doc.add_heading(title, 1)


doc.add_heading('TokAPedia user and project guide', 0)
paragraph('TokAPedia is a Laravel 11 general e-commerce platform. Guests browse products, Members purchase and view their own history, and Admins maintain products and categories. The implemented layouts and behavior follow O272-COMP6051-AP01-00.pdf.')
doc.add_heading('Run the application', 1)
for step in [
    'Use PHP 8.2 or newer, Composer and MySQL/XAMPP or SQLite. Run composer install. For a new installation, copy .env.example to .env and run php artisan key:generate.',
    'Set the database connection in .env. Run php artisan migrate --seed and php artisan storage:link. Existing store data is retained; the seeders skip a populated shop.',
    'Run php artisan serve and open http://127.0.0.1:8000 in your browser. All CSS, JavaScript, logos and product photos are local; no frontend build is required.',
]:
    doc.add_paragraph(step, style='List Number')
doc.add_heading('Demo access', 1)
table(['Role', 'Email or username', 'Password'], [
    ['Admin', 'admin@tokapedia.test\nadmin.tokapedia', 'AdminPass123!'],
    ['Member', 'member@tokapedia.test\nraka.member', 'MemberPass123!'],
])
doc.add_heading('Screenshot coverage', 1)
paragraph('The PDF contains 22 application screen examples. Its captions repeat Figure 9, so the last label is Figure 21. The following 22 primary captures reproduce that exact order and identify each original caption. They are actual browser captures of the implemented website. Eight additional required validation and empty states follow in an appendix.')
paragraph('The coverage index is docs/SCREENSHOTS.md. The complete technical checklist and the course rules requiring student confirmation are in docs/REQUIREMENTS.md. Submission timing, group conduct and whether assistance follows the taught methods cannot be certified by website tests.')

new_page('Roles, data and purchase behavior')
table(['Role', 'Navigation and access'], [
    ['Guest', 'Home, Search, Login and Register; product details include Login to Buy.'],
    ['Member', 'Home, Search, Cart, History, username/Profile and Logout. Cart and purchases are scoped to the current member.'],
    ['Admin', 'Home, Search, Manage Product, Manage Category, username/Profile and Logout.'],
])
doc.add_heading('Stock and checkout', 1)
paragraph('Adding a product reserves stock immediately. Increasing a cart quantity reserves the difference; decreasing or deleting releases it. Checkout saves transaction details and clears purchased rows atomically, without deducting stock again. Reservations remain until deletion or checkout, including after logout.')
paragraph('The server calculates integer-rupiah prices and totals. Receipts retain purchase-time names and prices. A changed checkout address applies only to that purchase. Admin stock represents available units excluding existing cart reservations.')
doc.add_heading('Database and migration', 1)
paragraph('The schema uses accounts, categories, products, carts, transactions and transaction_details with their corresponding relationships. The fresh demo has five products, five categories, two accounts and two historical transactions with two detail rows. IDs use two letters and three digits; transactional counters prevent duplicate allocation and reuse.')
paragraph('The targeted catalogue migration updates known demo entries and usernames while preserving IDs, current stock, cart quantities and purchase prices/quantities. Customized products are left intact. The current database was backed up and the preserved values compared before and after migration.')
doc.add_heading('Verification', 1)
paragraph('The updated feature suite passed on both SQLite and a separate MySQL database: 26 tests and 325 assertions each. Browser checks exercised all 14 pages, the three roles, registration, uploads, profile editing, cart operations and checkout. A request without a CSRF token returned 419. Four-column desktop layout and mobile navigation were checked. See docs/VERIFICATION.md for the full evidence and limits.')

new_page('Asset references')
paragraph('TokAPedia uses an original shopping-bag/check-mark wordmark and favicon, local system fonts and a consistent green interface. The footer contains the TokAPedia logo and copyright line. Five Unsplash photos illustrate the demonstration products.')
photos = [
    ('headphones.jpg', 'Wireless Headphones', '1505740420928-5e560c06d30e'),
    ('hoodie.jpg', 'Everyday Cotton Hoodie', '1556821840-3a63f95609a7'),
    ('keyboard.jpg', 'Compact Wireless Keyboard', '1587829741301-dc798b83add3'),
    ('desk-lamp.jpg', 'Adjustable Desk Lamp', '1507473885765-e6ed057f782c'),
    ('notebook.jpg', 'Spiral Notebook Set', '1531346878377-a5be20888e57'),
]
table(['Local asset in public/assets', 'Use'], [
    *[('products/' + file, title) for file, title, source in photos],
    ('brand/tokapedia-logo.svg and brand/tokapedia-icon.svg', 'Original TokAPedia wordmark and favicon'),
    ('bootstrap/css/bootstrap5.min.css and bootstrap/js/bootstrap5.bundle.min.js', 'Local Bootstrap 5.3.9 CSS and JavaScript'),
])
for file, title, source in photos:
    hyperlink(title + ' photo source', 'https://images.unsplash.com/photo-' + source)
hyperlink('Unsplash photo license', 'https://unsplash.com/license')
hyperlink('Bootstrap source and MIT license', 'https://github.com/twbs/bootstrap/blob/main/LICENSE')
paragraph('The PDF software table on page 2 specifies Laravel 11, which is retained despite the inconsistent Laravel 9.3.10 sentence on page 3. Product descriptions, demo people and original logo artwork were written for this project. See docs/ASSETS.md for the local file/source mapping.')

screens = json.loads((DOCS / 'screenshots/manifest.json').read_text(encoding='utf-8'))
extras = json.loads((DOCS / 'screenshots/additional/manifest.json').read_text(encoding='utf-8'))
assert len(screens) == 22
assert len(extras) == 8
coverage = ['# Screenshot coverage', '', 'The PDF contains 22 screen examples; Figure 9 occurs twice. The primary captures below follow document order exactly. Screenshots are unedited browser captures of the implemented site.', '', '| Order | PDF caption | PDF page | Screen |', '| --- | --- | --- | --- |']
for index, screen in enumerate(screens, 1):
    coverage.append(f'| {index:02} | {screen["reference"]} | {screen["pdf_page"]} | [{screen["title"]}](screenshots/{screen["file"]}) |')
coverage += ['', '## Additional required states', '', 'These states are specified in the PDF prose and are kept separate from its 22 pictured examples.', '', '| Capture | PDF rule | Screenshot |', '| --- | --- | --- |']
for index, screen in enumerate(extras, 1):
    coverage.append(f'| A{index} | {screen["reference"]}, page {screen["pdf_page"]} | [{screen["title"]}](screenshots/{screen["file"]}) |')
(DOCS / 'SCREENSHOTS.md').write_text('\n'.join(coverage) + '\n', encoding='utf-8')

for appendix, collection in [(False, screens), (True, extras)]:
    for index, screen in enumerate(collection, 1):
        prefix = f'Appendix A{index}' if appendix else f'{index:02}'
        new_page(prefix + '. ' + screen['title'])
        paragraph(screen['usage'])
        p = doc.add_paragraph(f'{screen["reference"]}, PDF page {screen["pdf_page"]}. Route: {screen["url"]}')
        p.paragraph_format.space_after = Pt(8)
        p.runs[0].font.size = Pt(10)
        file = DOCS / 'screenshots' / screen['file']
        with Image.open(file) as im:
            ratio = im.height / im.width
        width = min(6.5, 6.9 / ratio)
        pic = doc.add_paragraph()
        pic.alignment = WD_ALIGN_PARAGRAPH.CENTER
        pic.add_run().add_picture(str(file), width=Inches(width))
        caption = doc.add_paragraph(f'Capture {prefix}. {screen["title"]}. Actual local website.', style='Caption')
        caption.paragraph_format.keep_with_next = False

file = DOCS / 'TokAPedia-Project-Documentation.docx'
doc.core_properties.title = 'TokAPedia user and project guide'
doc.core_properties.subject = 'Usage, PDF-ordered screenshots, setup, asset references and verification'
doc.core_properties.author = 'TokAPedia project'
doc.save(file)
print(file)
