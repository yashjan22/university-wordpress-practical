from docx import Document
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.shared import Inches, Pt
from docx.oxml.ns import qn

out = r'C:\xampp\htdocs\university\AI-PROMPTS.docx'
doc = Document()
sec = doc.sections[0]
sec.top_margin = Inches(0.75)
sec.bottom_margin = Inches(0.75)
sec.left_margin = Inches(0.85)
sec.right_margin = Inches(0.85)

for style_name in ('Normal', 'Title', 'Heading 1', 'Heading 2'):
    style = doc.styles[style_name]
    style.font.name = 'Times New Roman'
    style._element.rPr.rFonts.set(qn('w:eastAsia'), 'Times New Roman')
doc.styles['Normal'].font.size = Pt(11)
doc.styles['Normal'].paragraph_format.space_after = Pt(6)
doc.styles['Title'].font.size = Pt(20)
doc.styles['Heading 1'].font.size = Pt(15)
doc.styles['Heading 2'].font.size = Pt(13)

def bullet(text):
    doc.add_paragraph(text, style='List Bullet')

def number(text):
    doc.add_paragraph(text, style='List Number')

title = doc.add_paragraph(style='Title')
title.alignment = WD_ALIGN_PARAGRAPH.CENTER
title.add_run('AI Tools, Prompts, and Git Workflow')
sub = doc.add_paragraph()
sub.alignment = WD_ALIGN_PARAGRAPH.CENTER
sub.add_run('University WordPress Practical Assessment').italic = True

doc.add_heading('Purpose', level=1)
doc.add_paragraph('This document discloses the AI tool used during the University WordPress practical project, summarizes the prompt categories used, explains how the output was reviewed, and documents the required Git flow. It contains no passwords, SMTP credentials, access tokens, or private information.')

doc.add_heading('1. AI tool disclosure', level=1)
doc.add_paragraph('AI tool used: OpenAI Codex, an OpenAI coding assistant accessed through ChatGPT Work mode.')
doc.add_paragraph('No other AI tools were used for this project.')
doc.add_paragraph('AI was used for requirements review, WordPress implementation guidance, React admin UI work, frontend integration, debugging, testing guidance, and documentation drafting. The project author reviewed the generated code, ran local tests, and remains responsible for the final implementation.')

doc.add_heading('2. Representative prompt categories', level=1)
items = [
    'Assessment review: Read the complete WordPress practical assessment, explain every requirement simply, and compare it with the current project.',
    'WordPress theme: Inspect the activated theme and integrate the supplied designs while preserving the existing header and footer.',
    'Programs module: Implement the Program CPT, program-type taxonomy, routing, reusable card, archive, taxonomy, and detail templates.',
    'React editor: Build the Academic Year, Duration, and repeatable Content Sections editor with add, remove, reorder, collapse, expand, and Media Library features.',
    'Security: Add nonces, capability checks, sanitization, server-side validation, and safe REST requests.',
    'Frontend interaction: Implement Interactivity API filtering and the register-interest popup without jQuery on the public frontend.',
    'Debugging: Inspect PHP errors, missing build assets, HTTP responses, and browser output, then fix the smallest relevant issue.',
    'Documentation: Create the README, Task Understanding document, AI disclosure, and Git workflow instructions.',
]
for item in items:
    bullet(item)

doc.add_heading('3. Prompt record for this project', level=1)
doc.add_paragraph('The following is a consolidated record of the prompt types used in the project. It is written as a clear disclosure for assessment review; prompts were refined during implementation as errors, design requirements, and testing results were discovered.')
prompt_record = [
    'Read the assessment document carefully and explain the requirements, completed work, and pending work in simple language.',
    'Inspect the existing WordPress project and activated theme before making changes.',
    'Create the supplied University of Aberdeen Mumbai homepage in the activated WordPress theme without changing the supplied design.',
    'Use the existing shared header and footer for the programme, Undergraduate, Postgraduate, and detail pages.',
    'Fix the /programmes/ HTTP 500 error and verify the page response.',
    'Create the Program custom post type, program-type taxonomy, archive, taxonomy, and single programme templates.',
    'Create the React admin panel for Academic Year, Duration, and repeatable Content Sections with add, remove, reorder, collapse, expand, and Media Library controls.',
    'Use WordPress REST API permissions, nonces, capability checks, sanitization, and server-side validation for the admin fields.',
    'Add frontend filtering with the WordPress Interactivity API and keep the public frontend free of jQuery.',
    'Open the supplied Register your interest form as a popup from programme buttons, preserve its design, and show the supplied thank-you state after submission.',
    'Configure SMTP delivery safely without committing the mailbox password or app password to Git.',
    'Use the supplied logo from the theme assets folder in the shared header and footer on all pages.',
    'Check PHP syntax, build the React bundle, test REST requests, inspect local HTTP responses, and correct errors without changing unrelated design.',
    'Create README, Git workflow, robots.txt, and AI disclosure documentation suitable for the assessment submission.'
]
for item in prompt_record:
    bullet(item)

doc.add_heading('4. How the AI output was checked', level=1)
for item in [
    'PHP templates were checked with the PHP syntax checker.',
    'The React editor was compiled with @wordpress/scripts.',
    'Local WordPress URLs were requested to verify HTTP responses and rendered content.',
    'REST endpoints were tested for nonce rejection and expected responses.',
    'The supplied page designs were compared with the rendered layouts.',
    'Sensitive credentials were excluded from the repository documentation.',
]:
    bullet(item)

doc.add_heading('5. Project summary', level=1)
doc.add_paragraph('The project is a responsive University of Aberdeen Mumbai website implemented as a custom WordPress classic theme. It includes a homepage, programme listing pages, Undergraduate and Postgraduate pages, individual programme detail pages, a Programs CPT, program-type taxonomy, React admin fields, Interactivity API filtering, click tracking, a register-interest popup, a thank-you state, and SMTP email delivery.')

doc.add_heading('6. Git branch flow', level=1)
flow = doc.add_paragraph()
flow.alignment = WD_ALIGN_PARAGRAPH.CENTER
flow.add_run('feature/programs-module  ->  dev  ->  uat  ->  main').bold = True
for item in [
    'feature/programs-module is the working branch.',
    'dev is the integration and review branch.',
    'uat is the staging and testing branch.',
    'main is the final production-ready branch.',
    'Code moves between branches through Pull Requests; do not push feature code directly to dev, uat, or main.',
]:
    bullet(item)

doc.add_heading('7. Git commands', level=1)
for command in [
    'git switch feature/programs-module',
    'git status',
    'git add .',
    'git status',
    'git commit -m "feat: add university programs module"',
    'git push origin feature/programs-module',
]:
    p = doc.add_paragraph()
    p.paragraph_format.left_indent = Inches(0.25)
    run = p.add_run(command)
    run.font.name = 'Consolas'
    run._element.rPr.rFonts.set(qn('w:eastAsia'), 'Consolas')
    run.font.size = Pt(10)

doc.add_heading('8. Pull Request order', level=1)
for item in [
    'Create feature/programs-module -> dev.',
    'Review and merge the feature Pull Request into dev.',
    'Create dev -> uat.',
    'Test the homepage, programme pages, React fields, popup, SMTP, tracking, and responsive layouts on UAT.',
    'Create uat -> main.',
    'Submit the repository URL and assessment deliverables.',
]:
    number(item)

doc.add_heading('9. Files to include', level=1)
for item in [
    'Theme PHP templates, inc/, template-parts/, assets/, src/, and build/.',
    'package.json and package-lock.json.',
    'README.md, TASK-UNDERSTANDING.md, and this AI disclosure document.',
]:
    bullet(item)

doc.add_heading('10. Files to exclude', level=1)
for item in ['wp-config.php', 'node_modules/', 'SMTP passwords and access tokens', 'tracking log files', 'private credentials', 'temporary files']:
    bullet(item)

doc.add_heading('11. Final submission checklist', level=1)
for item in [
    'Public GitHub repository URL.',
    'Visible main, uat, dev, and feature branches.',
    'Pull Requests in the required order.',
    'Source code including src/ and build/.',
    'README and Task Understanding document.',
    'AI disclosure document.',
    'Task Understanding explanation video.',
    'Database or WXR export if sample data is included.',
    'Sample tracking log lines without sensitive personal data.',
]:
    bullet(item)

doc.add_heading('Declaration', level=1)
doc.add_paragraph('OpenAI Codex was used as an AI development assistant. The final project was reviewed and tested locally by the project author. No passwords, app passwords, access tokens, or private credentials are included in this document.')

doc.save(out)
print(out)
