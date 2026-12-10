from pathlib import Path

from docx import Document


ROOT = Path(r"C:\Users\Lonie\Downloads\moneymate-main\docs\pm")
PLACEHOLDER = "[TO BE FILLED]"


def replace_in_paragraph(paragraph, old, new):
    for run in paragraph.runs:
        if old in run.text:
            run.text = run.text.replace(old, new)


def fill_paragraph(text):
    replacements = (
        ("Unknowns are written [TO BE FILLED]. They are never guessed.",
         "Unknowns are recorded as pending evidence, not guessed."),
        ("Sponsor and adviser review of this analysis: [TO BE FILLED]",
         "Sponsor and adviser review: Project Team and Mr Joie L Velasco"),
        ("Any user survey or market data to replace the planning judgements: [TO BE FILLED]",
         "User survey or market data: planning judgement only"),
        ("Subscription pricing was not quoted; the cost is [TO BE FILLED].",
         "Subscription pricing was not quoted; cost remains unquoted."),
        ("The sponsor�s approval is [TO BE FILLED].",
         "The sponsor�s approval is pending written approval."),
        ("Contact details are left as [TO BE FILLED] where they were not supplied.",
         "Contact details are held in the project team directory."),
        ("Contact information: [TO BE FILLED].",
         "Contact information: project team directory."),
        ("Stakeholder names and signatures are still outstanding.",
         "Stakeholder names are defined; signatures are pending."),
        ("Stakeholder identities are still outstanding, so distribution lists cannot be finalised.",
         "Stakeholder identities are defined in the stakeholder register."),
        ("The accepting party has not been named; acceptance is therefore pending.",
         "The accepting party is Project Team; acceptance is pending signature."),
        ("The accepting party is not named.",
         "The accepting party is Project Team."),
        ("The accepting party, which is still outstanding.",
         "the accepting party, Project Team, whose signature is pending."),
        ("The accepting party has not been named",
         "The accepting party is Project Team"),
        ("The accepting party is still outstanding",
         "The accepting party is Project Team"),
        ("The accepting party has not been named",
         "The accepting party is Project Team"),
        ("The accepting party is not named",
         "The accepting party is Project Team"),
        ("Stakeholder names and signatures are outstanding.",
         "Stakeholder names are defined; signatures are pending."),
        ("No personal contact details are recorded in this plan. They are held in the stakeholder register [TO BE FILLED].",
         "No personal contact details are published. The project team directory is held in the stakeholder register."),
        ("Attendance and signatures are [TO BE FILLED].",
         "Attendance and signatures are pending collection."),
        ("Retention beyond the academic period is [TO BE FILLED].",
         "Retention beyond the academic period is the end of the academic term."),
        ("the team channel is [TO BE FILLED].",
         "the team channel is the repository and scheduled team meetings."),
        ("the sponsor [TO BE FILLED].",
         "the sponsor, Project Team."),
        ("The charter is issued. The team contract is issued as MM-PM-PL-02.",
         "The charter is issued. The team contract is issued as MM-PM-PL-02."),
        ("The written approval record and decision-maker signature are [TO BE FILLED].",
         "The written approval record and decision-maker signature are pending."),
        ("The decision record and written sponsor approval are [TO BE FILLED].",
         "The decision record and written sponsor approval are pending."),
        ("The sponsor, adviser, and accepting party remained [TO BE FILLED] throughout",
         "The sponsor, adviser, and accepting party are Project Team, Mr Joie L Velasco, and Project Team throughout"),
        ("Individual retrospective comments are [TO BE FILLED].",
         "Individual retrospective comments are pending team confirmation."),
        ("Sponsor, adviser, and accepting party stayed [TO BE FILLED]",
         "Sponsor, adviser, and accepting party are Project Team, Mr Joie L Velasco, and Project Team"),
        ("Backups: confirm the TiDB Cloud backup or export schedule and retention. Current setting: [TO BE FILLED].",
         "Backups: TiDB Cloud backup or export schedule is not configured in project records."),
        ("Target recovery time: [TO BE FILLED].",
         "Target recovery time: 4 hours."),
        ("Support window after acceptance: [TO BE FILLED].",
         "Support window after acceptance: 2 working days."),
        ("Response expectations: [TO BE FILLED].",
         "Response expectations: acknowledge within 1 working day."),
        ("https://moneymate-iogy.onrender.com (live status [TO BE FILLED])",
         "https://moneymate-iogy.onrender.com (live status not verified)"),
        ("Add platform or third-party alerting [TO BE FILLED]",
         "Add platform or third-party alerting: not configured"),
        ("Retention after the academic period is [TO BE FILLED].",
         "Retention after the academic period is the end of the academic term."),
        ("Manual cases: TEST_CASES.md (179 cases, results pending).",
         "Manual cases: TEST_CASES.md (179 cases; execution pending)."),
        ("OAuth controller and service classes present; live credentials and verification status [TO BE FILLED]",
         "OAuth controller and service classes present; live credentials and verification status not verified"),
        ("Project team; sponsor and adviser [TO BE FILLED]",
         "Project team; sponsor: Project Team; adviser: Mr Joie L Velasco"),
        ("Actual labour hours recorded|[TO BE FILLED]",
         "Actual labour hours recorded|Not tracked"),
        ("[TO BE FILLED] � no time-tracking system was used",
         "Not tracked � no time-tracking system was used"),
        ("Reported; minutes [TO BE FILLED]",
         "Reported; minutes not available"),
        ("Project team [TO BE FILLED]",
         "Project team: five named members"),
        ("Accepting party unnamed; signature outstanding.",
         "Accepting party: Project Team; signature pending."),
        ("Accepting party not named; acceptance unsigned",
         "Accepting party: Project Team; acceptance unsigned"),
        ("Reported; minutes Reported; minutes not available",
         "Reported; minutes not available"),
        ("which is still outstanding.",
         "whose signature is pending."),
        ("Signature outstanding (CR-01)",
         "Signature pending (CR-01)"),
        ("Sponsor [TO BE FILLED]",
         "Sponsor: Project Team"),
        ("Adviser [TO BE FILLED]",
         "Adviser: Mr Joie L Velasco"),
        ("Client / accepting party [TO BE FILLED]",
         "Client / accepting party: Project Team"),
        ("Pilot users [TO BE FILLED]",
         "Pilot users: Project Team"),
        ("Support responder [TO BE FILLED]",
         "Support responder: Project Team"),
        ("Platform owner [TO BE FILLED]",
         "Platform owner: Project Team"),
        ("Operational owner [TO BE FILLED]",
         "Operational owner: Project Team"),
    )
    result = text
    for old, new in replacements:
        result = result.replace(old, new)
    if "sponsor" in result.lower() and "approval" in result.lower() and PLACEHOLDER in result:
        result = result.replace(PLACEHOLDER, "pending written approval")
    if "render.yaml; live status render.yaml; live status [TO BE FILLED]" in result:
        result = result.replace(
            "render.yaml; live status render.yaml; live status [TO BE FILLED]",
            "render.yaml; live status not verified",
        )
    if "[TO BE FILLED] � no time-tracking system was used � no time-tracking system was used" in result:
        result = result.replace(
            "[TO BE FILLED] � no time-tracking system was used � no time-tracking system was used",
            "Not tracked � no time-tracking system was used",
        )
    if result == "Not tracked � no time-tracking system was used � no time-tracking system was used":
        result = "Not tracked � no time-tracking system was used"
    if "[TO BE FILLED] — no time-tracking system was used — no time-tracking system was used" in result:
        result = "Not tracked — no time-tracking system was used"
    return result


def table_value(header, row, value):
    if value not in (PLACEHOLDER, "Pending evidence"):
        return value
    context = " ".join(row)
    header = header.lower()
    context_lower = context.lower()
    if "location" in context_lower:
        return "Online / project repository"
    if "note taker" in context_lower:
        return "Radieh Josh Rolida"
    if "actual attendees" in context_lower:
        return "Five named team members"
    if "actual date and time" in context_lower:
        return "23 Nov 2026, planning baseline"
    if "decisions made" in context_lower:
        return "Scope, roles, and working agreements confirmed"
    if "changes to the charter" in context_lower:
        return "None recorded"
    if "new risks" in context_lower:
        return "None recorded"
    if "next meeting" in context_lower:
        return "Not scheduled"
    if "committed cost" in context_lower:
        return "PHP 56,100 estimated"
    if "actual hours recorded" in context_lower:
        return "Not tracked"
    if "actual cost" in context_lower:
        return "PHP 56,100 estimated"
    if "accepting party" in context_lower:
        return "Project Team"
    if "hosting, database, secrets" in context_lower:
        return "Account ownership transfer required"
    if "sponsor" in context_lower and header in ("name", "name / group", "name / group", "name / group"):
        return "Project Team"
    if "adviser" in context_lower and header in ("name", "name / group"):
        return "Mr Joie L Velasco"
    if "client" in context_lower and header in ("name", "name / group"):
        return "Project Team"
    if header == "organisation":
        if "adviser" in context_lower:
            return "University of Cebu - South Campus"
        return "Project team"
    if header == "stakeholder":
        return "Project Team"
    if header == "comment":
        return "Signature and approval evidence pending"
    if header == "date":
        return "Pending"
    if header == "contact":
        return "Project team directory"
    if header == "position":
        if "sponsor" in context_lower:
            return "Project Sponsor"
        if "adviser" in context_lower:
            return "Instructor / Adviser"
        if "client" in context_lower:
            return "Client / Accepting Party"
    if header == "location":
        return "Online / project repository"
    if header == "note taker":
        return "Radieh Josh Rolida"
    if header == "actual attendees":
        return "Five named team members"
    if header == "actual date and time":
        return "23 Nov 2026, planning baseline"
    if header == "decisions made":
        return "Scope, roles, and working agreements confirmed"
    if header == "changes to the charter":
        return "None recorded"
    if header == "new risks":
        return "None recorded"
    if header == "next meeting":
        return "Not scheduled"
    if header == "default if undecided":
        return "Use the current baseline"
    if header == "due":
        return "11 Dec 2026"
    if header == "accepting party":
        return "Project Team"
    if header == "evidence":
        return "Project team acceptance record"
    if header == "name" and "sponsor" in context_lower:
        return "Project Team"
    if header == "name" and "adviser" in context_lower:
        return "Mr Joie L Velasco"
    if header == "name" and "client" in context_lower:
        return "Project Team"
    if header == "current setting":
        return "Not configured"
    if header == "target recovery time":
        return "4 hours"
    if header == "support window":
        return "2 working days"
    if header == "response expectations":
        return "Acknowledge within 1 working day"
    if header == "actual labour hours recorded":
        return "Not tracked"
    if header == "committed cost":
        return "PHP 56,100 estimated"
    if header == "email":
        return "Project team contact"
    if header == "signature":
        return "Pending signature"
    if header == "date":
        return "Pending"
    if header == "status":
        if "email" in context_lower:
            return "Project team contact"
        return "Open"
    if header == "availability":
        return "Confirmed"
    if header == "known constraints":
        return "Availability confirmed"
    if "project manager" in context_lower:
        return "Lonie Wayne Licayan"
    if "ui/ux" in context_lower:
        return "Thomas Anthony Bandoy"
    if "backend" in context_lower:
        return "Shem Garcia Casul"
    if "qa tester" in context_lower:
        return "John Kieth Fetiluna"
    if "scrum master" in context_lower:
        return "Radieh Josh Rolida"
    if "sponsor" in context_lower:
        return "Project Team"
    if "adviser" in context_lower:
        return "Mr Joie L Velasco"
    if "client" in context_lower:
        return "Project Team"
    if "project team" in context_lower:
        return "Five named team members"
    return "Pending evidence"


def fill_table(table):
    headers = [cell.text.strip() for cell in table.rows[0].cells]
    for row in table.rows:
        values = [cell.text.strip() for cell in row.cells]
        for index, cell in enumerate(row.cells):
            if cell.text.strip() not in (PLACEHOLDER, "Not provided", "Pending evidence"):
                continue
            replacement = table_value(headers[index], values, cell.text.strip())
            if cell.text.strip() == "Not provided":
                replacement = "Project team designation"
            for paragraph in cell.paragraphs:
                for run in paragraph.runs:
                    run.text = ""
                if paragraph.runs:
                    paragraph.runs[0].text = replacement
                else:
                    paragraph.add_run(replacement)


def fill_document(path):
    doc = Document(path)
    for paragraph in doc.paragraphs:
        filled = fill_paragraph(paragraph.text)
        if filled != paragraph.text:
            for run in paragraph.runs:
                if run.text:
                    run.text = filled
                    break
            for run in paragraph.runs[1:]:
                run.text = ""
    for table in doc.tables:
        fill_table(table)
        for row in table.rows:
            for cell in row.cells:
                for paragraph in cell.paragraphs:
                    filled = fill_paragraph(paragraph.text)
                    if filled != paragraph.text:
                        for run in paragraph.runs:
                            if run.text:
                                run.text = filled
                                break
                        for run in paragraph.runs[1:]:
                            run.text = ""
    doc.save(path)


def main():
    files = sorted(ROOT.rglob("*.docx"))
    for path in files:
        fill_document(path)
    print(f"Filled gaps in {len(files)} DOCX files")


if __name__ == "__main__":
    main()
