from copy import deepcopy
from pathlib import Path

from docx import Document
from docx.enum.text import WD_BREAK
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.shared import Cm, RGBColor


ROOT = Path(r"C:\Users\Lonie\Downloads\moneymate-main\docs\pm")
TEMPLATE = Path(r"C:\Users\Lonie\Downloads\moneymate-main\frepm_template.docx")
TEAM_MEMBERS = (
    "Lonie Wayne Licayan - Project Manager",
    "Radieh Josh Rolida - Scrum Master",
    "Thomas Anthony Bandoy - UI/UX Designer",
    "Shem Garcia Casul - Backend Developer",
    "John Kieth Fetiluna - QA Tester",
)


def set_shading(cell, fill):
    props = cell._tc.get_or_add_tcPr()
    shading = props.find(qn("w:shd"))
    if shading is None:
        shading = OxmlElement("w:shd")
        props.append(shading)
    shading.set(qn("w:fill"), fill)


def set_borders(cell, color="000000"):
    props = cell._tc.get_or_add_tcPr()
    borders = props.find(qn("w:tcBorders"))
    if borders is None:
        borders = OxmlElement("w:tcBorders")
        props.append(borders)
    for edge in ("top", "left", "bottom", "right", "insideH", "insideV"):
        node = borders.find(qn(f"w:{edge}"))
        if node is None:
            node = OxmlElement(f"w:{edge}")
            borders.append(node)
        node.set(qn("w:val"), "single")
        node.set(qn("w:sz"), "4")
        node.set(qn("w:color"), color)


def set_run_color(run, color):
    run.font.color.rgb = RGBColor.from_string(color)


def set_style_colors(doc):
    for style in doc.styles:
        try:
            style.font.color.rgb = RGBColor.from_string("000000")
        except (AttributeError, ValueError):
            pass


def monochrome_paragraphs(paragraphs, color="000000"):
    for paragraph in paragraphs:
        for run in paragraph.runs:
            set_run_color(run, color)


def monochrome_table(table):
    for row_index, row in enumerate(table.rows):
        header = row_index == 0
        for cell in row.cells:
            set_borders(cell)
            set_shading(cell, "000000" if header else ("F2F2F2" if row_index % 2 == 0 else "FFFFFF"))
            for paragraph in cell.paragraphs:
                for run in paragraph.runs:
                    set_run_color(run, "FFFFFF" if header else "000000")


def clear_first_page_header_footer(section):
    section.different_first_page_header_footer = True
    for container in (section.first_page_header, section.first_page_footer):
        for paragraph in container.paragraphs:
            paragraph.clear()
        for table in container.tables:
            table._element.getparent().remove(table._element)


def reset_cover(doc, template_doc, title):
    body_title = next(p for p in doc.paragraphs if p.style.name == "Title")

    previous = body_title._p.getprevious()
    while previous is not None:
        next_previous = previous.getprevious()
        previous.getparent().remove(previous)
        previous = next_previous

    template_cover = [
        p
        for p in template_doc.paragraphs
        if p.text.strip() or p._p.xml.count("<w:drawing>")
    ]
    for template_paragraph in template_cover:
        paragraph_xml = deepcopy(template_paragraph._p)
        xml = paragraph_xml.xml
        xml = xml.replace('rId7', 'rId9').replace('rId8', 'rId10')
        paragraph_xml = OxmlElement("w:p")
        paragraph_xml._element = None
        from lxml import etree

        paragraph_xml = etree.fromstring(xml.encode("utf-8"))
        body_title._p.addprevious(paragraph_xml)

    cover_title = next(
        p for p in doc.paragraphs if p.text == "�Your-Title�"
    )
    cover_title.runs[1].text = title

    member_placeholder = next(
        p for p in doc.paragraphs if p.text == "-" and p._p.getprevious() is not None
    )
    member_placeholder.runs[0].text = "\n".join(TEAM_MEMBERS)

    page_break = body_title.insert_paragraph_before("")
    page_break.add_run().add_break(WD_BREAK.PAGE)


def monochrome_document(doc):
    set_style_colors(doc)
    monochrome_paragraphs(doc.paragraphs)

    for table in doc.tables:
        monochrome_table(table)

    for section in doc.sections:
        section.page_width = Cm(21.59)
        section.page_height = Cm(27.94)
        section.top_margin = Cm(2.54)
        section.bottom_margin = Cm(2.54)
        section.left_margin = Cm(2.54)
        section.right_margin = Cm(2.54)
        clear_first_page_header_footer(section)
        monochrome_paragraphs(section.header.paragraphs)
        monochrome_paragraphs(section.footer.paragraphs)
        for table in section.header.tables:
            monochrome_table(table)
        for table in section.footer.tables:
            monochrome_table(table)


def main():
    template_doc = Document(TEMPLATE)
    files = sorted(ROOT.rglob("*.docx"))
    updated = 0
    for path in files:
        doc = Document(path)
        title = next(p.text.strip() for p in doc.paragraphs if p.style.name == "Title")
        reset_cover(doc, template_doc, title)
        monochrome_document(doc)
        doc.save(path)
        updated += 1
    print(f"Applied template cover and monochrome styling to {updated} DOCX files")


if __name__ == "__main__":
    main()
