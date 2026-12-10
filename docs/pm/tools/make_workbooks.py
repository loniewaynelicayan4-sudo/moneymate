"""Generate the MoneyMate .xlsx workbooks.

All figures are planning estimates built from the assumptions recorded in
docs/pm/00_Document_Index.md. No real supplier quote, salary, or user survey
was used.

Usage: python docs/pm/tools/make_workbooks.py
"""

from __future__ import annotations

from pathlib import Path

from openpyxl import Workbook
from openpyxl.chart import BarChart, Reference
from openpyxl.styles import Alignment, Border, Font, PatternFill, Side
from openpyxl.utils import get_column_letter

ROOT = Path(__file__).resolve().parent.parent
PRE = ROOT / "01_Pre_Initiation"
PLAN = ROOT / "03_Planning"

TITLE = Font(name="Calibri", size=16, bold=True, color="1F3864")
HEAD = Font(bold=True, color="FFFFFF")
HEAD_FILL = PatternFill("solid", fgColor="1F3864")
SUB_FILL = PatternFill("solid", fgColor="D9E2F3")
MONEY = '"PHP" #,##0.00'
PCT = "0.00%"
THIN = Side(style="thin", color="B4C6E7")
BOX = Border(left=THIN, right=THIN, top=THIN, bottom=THIN)


def title(ws, text: str, subtitle: str) -> None:
    ws["A1"] = "MoneyMate Personal Finance Management Web Application"
    ws["A1"].font = TITLE
    ws["A2"] = text
    ws["A2"].font = Font(size=13, bold=True, color="2F5597")
    ws["A3"] = subtitle
    ws["A3"].font = Font(italic=True, size=9, color="595959")
    ws.column_dimensions["A"].width = 34
    for column in "BCDEFGH":
        ws.column_dimensions[column].width = 17


def header(ws, row: int, values: list[str]) -> None:
    for offset, value in enumerate(values):
        cell = ws.cell(row=row, column=1 + offset, value=value)
        cell.font = HEAD
        cell.fill = HEAD_FILL
        cell.alignment = Alignment(horizontal="center", vertical="center", wrap_text=True)
        cell.border = BOX


def money(ws, row: int, column: int) -> None:
    ws.cell(row=row, column=column).number_format = MONEY


def financial_workbook() -> None:
    wb = Workbook()
    wb.calculation.fullCalcOnLoad = True

    assumptions = wb.active
    assumptions.title = "Assumptions"
    title(assumptions, "Financial Analysis - Assumptions", "All amounts in Philippine pesos (PHP). Estimates only.")
    header(assumptions, 5, ["ID", "Assumption", "Value", "Basis / note"])
    rows = [
        ("A-03", "Development labour", 340, "Estimated hours across five team roles"),
        ("A-08", "Blended labour rate (PHP/hour)", 150, "Uniform planning rate; not a market quote"),
        ("", "Development labour cost (PHP)", 51000, "340 hours x PHP 150"),
        ("", "Contingency", 0.10, "10% of labour"),
        ("", "Total development cost (PHP)", 56100, "Labour + contingency; infrastructure PHP 0"),
        ("A-04", "Discount rate", 0.10, "Planning assumption; sponsor to confirm"),
        ("A-04", "System life (years)", 3, "Benefits measured over three years; no terminal value"),
        ("", "Operating cost per year (PHP)", 9000, "5 maintenance hours/month x PHP 150"),
        ("A-05", "Active users", 40, "Planning assumption; no user survey conducted"),
        ("A-05", "Hours saved per user per month", 0.5, "Planning assumption"),
        ("A-05", "Value per saved hour (PHP)", 150, "Same blended rate as labour"),
        ("", "Benefit per user per year (PHP)", 900, "0.5 h x 12 months x PHP 150"),
        ("", "Annual benefit (PHP)", 36000, "40 users x PHP 900"),
        ("A-09", "Hosting / database / Google APIs", 0, "Free tiers; upgrade cost not included"),
        ("", "Domain name", 0, "Not purchased; [TO BE FILLED] if required"),
    ]
    for index, row in enumerate(rows, start=6):
        for offset, value in enumerate(row):
            cell = assumptions.cell(row=index, column=1 + offset, value=value)
            cell.border = BOX
            cell.alignment = Alignment(vertical="top", wrap_text=offset == 3)
        if isinstance(row[2], float) and row[2] < 1:
            assumptions.cell(row=index, column=3).number_format = "0%"
        elif isinstance(row[2], (int, float)) and "PHP" in row[1]:
            money(assumptions, index, 3)

    cash = wb.create_sheet("Cash Flow")
    title(cash, "Cash Flow, NPV, ROI and Payback", "Year 0 = development; Years 1-3 = operation.")
    header(cash, 5, ["Line", "Year 0", "Year 1", "Year 2", "Year 3", "Total"])
    cash["A6"] = "Benefits"
    for column in range(2, 6):
        cash.cell(row=6, column=column, value=0 if column == 2 else 36000)
    cash["A7"] = "Operating costs"
    for column in range(2, 6):
        cash.cell(row=7, column=column, value=0 if column == 2 else -9000)
    cash["A8"] = "Development cost"
    for column in range(2, 6):
        cash.cell(row=8, column=column, value=-56100 if column == 2 else 0)
    cash["A9"] = "Net cash flow"
    for column in range(2, 6):
        cash.cell(row=9, column=column, value=f"={get_column_letter(column)}6+{get_column_letter(column)}7+{get_column_letter(column)}8")
    cash["A10"] = "Discount factor"
    for index, column in enumerate(range(2, 6)):
        cash.cell(row=10, column=column, value=1 if index == 0 else f"=1/(1+$C$17)^{index}")
    cash["A11"] = "Discounted benefits"
    for column in range(2, 6):
        cash.cell(row=11, column=column, value=f"={get_column_letter(column)}6*{get_column_letter(column)}10")
    cash["A12"] = "Discounted costs"
    for column in range(2, 6):
        cash.cell(row=12, column=column, value=f"=-({get_column_letter(column)}7+{get_column_letter(column)}8)*{get_column_letter(column)}10")
    cash["A13"] = "Discounted net"
    for column in range(2, 6):
        cash.cell(row=13, column=column, value=f"={get_column_letter(column)}11-{get_column_letter(column)}12")
    cash["A14"] = "Cumulative net (undiscounted)"
    cash["B14"] = "=B9"
    for column in range(3, 6):
        cash.cell(row=14, column=column, value=f"={get_column_letter(column - 1)}14+{get_column_letter(column)}9")
    cash["A15"] = "Cumulative discounted net"
    cash["B15"] = "=B13"
    for column in range(3, 6):
        cash.cell(row=15, column=column, value=f"={get_column_letter(column - 1)}15+{get_column_letter(column)}13")

    cash["A17"] = "Discount rate"
    cash["B17"] = 0.1
    cash["C17"] = 0.1
    cash["C17"].number_format = "0%"
    cash["A18"] = "NPV (PHP)"
    cash["C18"] = "=B9+NPV(C17,C9:E9)"
    cash["A19"] = "Total discounted benefits (PHP)"
    cash["C19"] = "=SUM(C11:F11)"
    cash["A20"] = "Total discounted costs (PHP)"
    cash["C20"] = "=SUM(C12:F12)"
    cash["A21"] = "Discounted ROI"
    cash["C21"] = "=(C19-C20)/C20"
    cash["A22"] = "Payback (years, undiscounted)"
    cash["C22"] = "=2+ABS(D14)/E9"
    cash["A23"] = "Payback (years, discounted)"
    cash["C23"] = "=2+ABS(D15)/E13"
    cash["A24"] = "IRR"
    cash["C24"] = "=IRR(B9:E9)"
    cash["A25"] = "Break-even active users"
    cash["C25"] = "=(-B8/((1-(1+C17)^-3)/C17)+9000)/900"

    for row in range(6, 16):
        for column in range(2, 7):
            cell = cash.cell(row=row, column=column)
            cell.border = BOX
            if row in (6, 7, 8, 9, 11, 12, 13, 14, 15):
                cell.number_format = MONEY
            if row == 10:
                cell.number_format = "0.0000"
    for row in (18, 19, 20):
        money(cash, row, 3)
    cash["C21"].number_format = PCT
    cash["C22"].number_format = "0.00"
    cash["C23"].number_format = "0.00"
    cash["C24"].number_format = PCT
    cash["C25"].number_format = "0.0"

    sensitivity = wb.create_sheet("Sensitivity")
    title(sensitivity, "Sensitivity of NPV to Benefit Change", "Operating cost held at PHP 9,000/year.")
    header(sensitivity, 5, ["Change in annual benefit", "Annual benefit", "NPV", "Payback (years)"])
    for index, change in enumerate([-0.4, -0.3, -0.2, -0.1, 0, 0.1, 0.2, 0.3, 0.4], start=6):
        sensitivity.cell(row=index, column=1, value=change).number_format = "0%"
        sensitivity.cell(row=index, column=2, value=f"=36000*(1+A{index})").number_format = MONEY
        sensitivity.cell(row=index, column=3, value=f"=B9+NPV(0.1,B{index}-9000,B{index}-9000,B{index}-9000)").number_format = MONEY
        sensitivity.cell(row=index, column=4, value=f"=IF(B{index}-9000<=0,\"n/a\",56100/(B{index}-9000))").number_format = "0.00"

    breakeven = wb.create_sheet("Break-even")
    title(breakeven, "Break-even Users", "NPV over three years at 10%; PHP 900 benefit per user per year.")
    header(breakeven, 5, ["Active users", "Annual benefit", "NPV", "Decision"])
    for index, users in enumerate(range(20, 51, 5), start=6):
        breakeven.cell(row=index, column=1, value=users)
        breakeven.cell(row=index, column=2, value=f"=A{index}*900").number_format = MONEY
        breakeven.cell(row=index, column=3, value=f"=B9+NPV(0.1,B{index}-9000,B{index}-9000,B{index}-9000)").number_format = MONEY
        breakeven.cell(row=index, column=4, value=f"=IF(C{index}>=0,\"Positive NPV\",\"Negative NPV\")")

    wb.save(PRE / "03_Financial_Analysis.xlsx")


def scoring_workbook() -> None:
    wb = Workbook()
    wb.calculation.fullCalcOnLoad = True
    ws = wb.active
    ws.title = "Weighted Scoring"
    title(ws, "Weighted Scoring Model - Project Selection", "Scores 0-100 are team judgement (assumption A-07).")
    header(ws, 5, ["Criterion", "Weight", "MoneyMate score", "MoneyMate weighted", "Commercial app score", "Commercial app weighted", "Spreadsheet score", "Spreadsheet weighted"])

    criteria = [
        ("Supports learning and financial-literacy objectives", 0.25, 95, 55, 45),
        ("Affordable within the PHP 56,100 estimate", 0.20, 90, 40, 100),
        ("Uses realistic, available technology", 0.15, 90, 95, 100),
        ("Can be delivered by the baseline finish date", 0.15, 75, 95, 100),
        ("Provides a positive NPV under the stated assumptions", 0.15, 70, 40, 55),
        ("Low risk to scope, time and cost", 0.10, 70, 85, 90),
    ]
    for index, (name, weight, a, b, c) in enumerate(criteria, start=6):
        ws.cell(row=index, column=1, value=name).alignment = Alignment(wrap_text=True, vertical="top")
        ws.cell(row=index, column=2, value=weight).number_format = "0%"
        ws.cell(row=index, column=3, value=a)
        ws.cell(row=index, column=5, value=b)
        ws.cell(row=index, column=7, value=c)
        ws.cell(row=index, column=4, value=f"=$B{index}*C{index}")
        ws.cell(row=index, column=6, value=f"=$B{index}*E{index}")
        ws.cell(row=index, column=8, value=f"=$B{index}*G{index}")
        for column in range(1, 9):
            ws.cell(row=index, column=column).border = BOX

    ws["A12"] = "Total"
    ws["A12"].font = Font(bold=True)
    ws["B12"] = "=SUM(B6:B11)"
    ws["B12"].number_format = "0%"
    ws["D12"] = "=SUM(D6:D11)"
    ws["F12"] = "=SUM(F6:F11)"
    ws["H12"] = "=SUM(H6:H11)"
    for cell in ("B12", "D12", "F12", "H12"):
        ws[cell].font = Font(bold=True)
        ws[cell].fill = SUB_FILL
        ws[cell].border = BOX
    ws["A15"] = "Ranking"
    ws["A15"].font = Font(bold=True)
    ws["B15"] = "1. MoneyMate (in-house)"
    ws["B16"] = "2. Spreadsheet (do nothing)"
    ws["B17"] = "3. Commercial application"

    summary = [
        ("MoneyMate (in-house)", "=D12"),
        ("Commercial application", "=F12"),
        ("Spreadsheet (do nothing)", "=H12"),
    ]
    ws["A19"] = "Option"
    ws["B19"] = "Weighted score"
    for cell in ("A19", "B19"):
        ws[cell].font = HEAD
        ws[cell].fill = HEAD_FILL
        ws[cell].border = BOX
    for index, (name, formula) in enumerate(summary, start=20):
        ws.cell(row=index, column=1, value=name).border = BOX
        ws.cell(row=index, column=2, value=formula).border = BOX

    chart = BarChart()
    chart.title = "Weighted Score by Option"
    chart.y_axis.title = "Weighted score"
    data = Reference(ws, min_col=2, max_col=2, min_row=19, max_row=22)
    cats = Reference(ws, min_col=1, min_row=20, max_row=22)
    chart.add_data(data, titles_from_data=True)
    chart.set_categories(cats)
    chart.height = 8
    chart.width = 16
    ws.add_chart(chart, "D18")
    wb.save(PRE / "04_Weighted_Scoring_Model.xlsx")


def cost_workbook() -> None:
    wb = Workbook()
    wb.calculation.fullCalcOnLoad = True
    ws = wb.active
    ws.title = "Labour Estimate"
    title(ws, "Cost Estimate - Labour", "Estimate only. 340 hours at a blended PHP 150/hour (A-03, A-08).")
    header(ws, 5, ["WBS", "Work package / activity", "Role", "Hours", "Rate (PHP/h)", "Cost (PHP)"])
    lines = [
        ("1.1", "Stakeholder identification and charter", "Project Manager", 6),
        ("1.2", "Kick-off and team contract", "Project Manager", 4),
        ("1.3", "Kick-off and team contract", "Scrum Master", 4),
        ("2.1", "Scope statement and WBS", "Project Manager", 10),
        ("2.2", "Requirements and traceability", "Project Manager", 6),
        ("2.3", "Requirements and traceability", "QA Tester", 2),
        ("2.4", "Schedule, cost and risk baseline", "Project Manager", 12),
        ("2.5", "Quality, communications and procurement plans", "Project Manager", 8),
        ("3.1", "UI/UX design and design system", "UI/UX Designer", 45),
        ("3.2", "Authentication and profile", "Backend Developer", 20),
        ("3.3", "Transactions and categories", "Backend Developer", 24),
        ("3.4", "Budgets", "Backend Developer", 12),
        ("3.5", "Savings goals", "Backend Developer", 10),
        ("3.6", "Recurring transactions and scheduler", "Backend Developer", 12),
        ("3.7", "Dashboard and reports", "Backend Developer", 14),
        ("3.8", "Notifications and insights", "Backend Developer", 16),
        ("3.9", "Google sign-in and Calendar sync", "Backend Developer", 8),
        ("3.10", "Deployment configuration", "Backend Developer", 4),
        ("3.11", "Automated test suite", "QA Tester", 26),
        ("3.12", "Manual test cases and regression", "QA Tester", 26),
        ("3.13", "UI review and responsive fixes", "UI/UX Designer", 15),
        ("3.14", "Sprint facilitation and backlog", "Scrum Master", 36),
        ("4.1", "Progress reporting and change control", "Project Manager", 8),
        ("5.1", "Acceptance, transition and final report", "Project Manager", 4),
        ("5.2", "Lessons learned and presentation", "Project Manager", 2),
        ("5.3", "Test report and defect closure", "QA Tester", 6),
    ]
    for index, (wbs, activity, role, hours) in enumerate(lines, start=6):
        ws.cell(row=index, column=1, value=wbs)
        ws.cell(row=index, column=2, value=activity)
        ws.cell(row=index, column=3, value=role)
        ws.cell(row=index, column=4, value=hours)
        ws.cell(row=index, column=5, value=150)
        ws.cell(row=index, column=6, value=f"=D{index}*E{index}").number_format = MONEY
        for column in range(1, 7):
            ws.cell(row=index, column=column).border = BOX

    total_row = 6 + len(lines)
    ws.cell(row=total_row, column=2, value="Labour subtotal").font = Font(bold=True)
    ws.cell(row=total_row, column=4, value=f"=SUM(D6:D{total_row - 1})")
    ws.cell(row=total_row, column=6, value=f"=SUM(F6:F{total_row - 1})").number_format = MONEY
    ws.cell(row=total_row + 1, column=2, value="Contingency (10%)")
    ws.cell(row=total_row + 1, column=6, value=f"=F{total_row}*0.1").number_format = MONEY
    ws.cell(row=total_row + 2, column=2, value="Total estimated project cost").font = Font(bold=True)
    ws.cell(row=total_row + 2, column=6, value=f"=F{total_row}+F{total_row + 1}").number_format = MONEY
    ws.cell(row=total_row + 2, column=6).fill = SUB_FILL

    sheet = wb.create_sheet("Other Costs")
    title(sheet, "Cost Estimate - Non-labour", "Free tiers assumed; upgrade or domain costs are not included.")
    header(sheet, 5, ["Item", "Option chosen", "Annual cost (PHP)", "Note"])
    extras = [
        ("Application hosting", "Render free web service", 0, "Free plan; cold starts expected"),
        ("Database", "TiDB Cloud Serverless", 0, "Free tier; quotas [TO BE FILLED]"),
        ("Source control", "GitHub", 0, "Free plan"),
        ("Google APIs", "Google Identity / Calendar", 0, "No paid quota assumed"),
        ("Domain name", "[TO BE FILLED]", 0, "Not purchased at time of writing"),
        ("Development tools", "VS Code, Composer, npm", 0, "Already installed"),
    ]
    for index, row in enumerate(extras, start=6):
        for offset, value in enumerate(row):
            cell = sheet.cell(row=index, column=1 + offset, value=value)
            cell.border = BOX
            cell.alignment = Alignment(wrap_text=True, vertical="top")
        money(sheet, index, 3)
    sheet.cell(row=13, column=1, value="Total non-labour").font = Font(bold=True)
    sheet.cell(row=13, column=3, value="=SUM(C6:C11)").number_format = MONEY

    wb.save(PLAN / "12_Cost_Estimate.xlsx")


if __name__ == "__main__":
    financial_workbook()
    scoring_workbook()
    cost_workbook()
    print("workbooks written")
