---
name: civic-report
description: Specialist public complaint analysis skill for CivicAI.
---

# Civic Report Skill

Use this skill when processing natural language public complaints submitted by citizens.

## Procedure
1. Parse citizen input.
2. Match input against municipal category domain rules (DPU, DLH, DINKES, DISDIK, DISHUB, DINSOS, SATPOL, BPBD, ADM, LAIN).
3. Evaluate confidence score (0.00 to 1.00).
4. Output JSON response payload.
