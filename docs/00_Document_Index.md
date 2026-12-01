---
title: "Document Index"
subtitle: "MoneyMate"
author: "MoneyMate Project Team"
date: "2026-12-01"
doc-id: "MM-00"
version: "1.0"
status: "Draft"
---

## Purpose

This index is the entry point to the MoneyMate project document set. It lists every
document in lifecycle order, states which phase produces it, and gives the source file
that is rendered to Word.

## How the set is built

Each document is a markdown file in this folder with YAML front matter. Pandoc renders
every file to `.docx` using the shared style template `_reference.docx`.

```powershell
powershell -ExecutionPolicy Bypass -File docs/build.ps1
```

Output is written to `docs/out/`. Edit the `.md` source, never the `.docx`.

## Document set

| ID | Document | Phase | Source file | Produced when |
|---|---|---|---|---|
| MM-01 | Business Case | Initiating | `01_Business_Case.md` | Before the charter, to justify the investment |
| MM-02 | Project Charter | Initiating | `02_Project_Charter.md` | At authorisation, to give the team permission to proceed |
| MM-03 | Stakeholder Register | Initiating | `03_Stakeholder_Register.md` | Once the sponsor and users are known |
| MM-04 | Project Roadmap | Initiating | `04_Project_Roadmap.md` | After the charter, to set direction and phases |
| MM-05 | Business Requirements Document | Planning | `05_Business_Requirements_Document.md` | Before design, to fix the agreed scope |
| MM-06 | Project Management Plan | Planning | `06_Project_Management_Plan.md` | At planning close, to integrate every subsidiary plan |
| MM-07 | Work Breakdown Structure | Planning | `07_Work_Breakdown_Structure.md` | When scope is defined, to decompose the work |
| MM-08 | Project Schedule | Planning | `08_Project_Schedule.md` | After the WBS, to sequence and date the work |
| MM-09 | Project Budget | Planning | `09_Budget.md` | After the schedule, to cost the work |
| MM-10 | Resource Management Plan | Planning | `10_Resource_Management_Plan.md` | When roles and capacity are agreed |
| MM-11 | Team Charter | Planning | `11_Team_Charter.md` | At team formation, to agree working rules |
| MM-12 | Risk Management Plan | Planning | `12_Risk_Management_Plan.md` | Before risk identification, to set the method |
| MM-13 | Risk Register | Planning | `13_Risk_Register.md` | After the risk plan, and maintained throughout |
| MM-14 | Communication Plan | Planning | `14_Communication_Plan.md` | When stakeholders and cadence are known |
| MM-15 | Change Management Plan | Planning | `15_Change_Management_Plan.md` | Before execution, to control scope changes |
| MM-16 | Technical Design Document | Executing | `16_Technical_Design_Document.md` | Before build, to record the architecture |
| MM-17 | Test Plan | Executing | `17_Test_Plan.md` | Before testing, to define coverage and evidence |
| MM-18 | Project Execution Report | Executing | `18_Execution_Status_Report.md` | During execution, to record progress and decisions |
| MM-19 | Status Report | Monitoring | `19_Status_Report.md` | Recurring, to report period performance |
| MM-20 | Issue Log | Monitoring | `20_Issue_Log.md` | As issues arise, to track resolution |
| MM-21 | Change Request Form | Monitoring | `21_Change_Request_Form.md` | Whenever scope, cost or time changes |
| MM-22 | RAID Log | Monitoring | `22_RAID_Log.md` | Continuously, to hold risks, assumptions, issues and dependencies |
| MM-23 | Requirements Traceability Matrix | Monitoring | `23_Requirements_Traceability_Matrix.md` | After requirements, to link them to design and tests |
| MM-24 | Performance Monitoring Report | Monitoring | `24_Performance_Monitoring.md` | At each reporting point, to compare plan with actual |
| MM-25 | EVM Dashboard | Monitoring | `25_EVM_Dashboard.md` | Once baselines exist, to track earned value |
| MM-26 | UAT Plan | Closing | `26_UAT_Plan.md` | Before acceptance, to prove the product meets requirements |
| MM-27 | Handover and Acceptance | Closing | `27_Handover_and_Acceptance.md` | At delivery, to transfer ownership and record sign-off |
| MM-28 | Lessons Learned | Closing | `28_Lessons_Learned.md` | At closure, to capture what to repeat and avoid |
| MM-29 | Project Closure Report | Closing | `29_Project_Closure_Report.md` | At closure, to formally end the project |

## Coverage by phase

| Phase | Documents | Count |
|---|---|---|
| Initiating | MM-01 to MM-04 | 4 |
| Planning | MM-05 to MM-15 | 11 |
| Executing | MM-16 to MM-18 | 3 |
| Monitoring and Controlling | MM-19 to MM-25 | 7 |
| Closing | MM-26 to MM-29 | 4 |
| **Total** | | **29** |

## Keeping the set consistent

A change to a project fact — date, budget, team, scope or threshold — must be applied to
every document that states it. After editing, rebuild the whole set so the `.docx`
outputs never disagree with the sources.

## Source

The structures are adapted from `mirichard/pm-tools-templates` (MIT). See
`ATTRIBUTION.md` for the upstream files and the licence notice.
