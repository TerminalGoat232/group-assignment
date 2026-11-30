USE susnium_management;
SET NAMES utf8mb4;

INSERT INTO jobs
  (job_ref, job_name, job_description, min_salary, max_salary,
   reporting_line, responsibilities, requirements)
VALUES
('ENRSC',
 'ENERGY RESEARCHER (ENRSC)',
 'Research the effectiveness of solar and wind energy sources and their impacts on current economic landscape.',
 100000, 100000,
 'Director of Research & Development',
 'Conduct research on renewable energy technologies, strategies, and policies.\nCollaborate with other researchers, engineers, and technicians on research projects.\nAnalyze data and present research findings in a clear and concise manner.\nStay up-to-date with the latest advancements in renewable energy.\nWrite research papers, reports, and other publications.',
 'Master''s degree in Energy, Physics, Engineering or a similar field\nGood experience in energy technologies and policies\nAble to catch-up with trending technologies\nBuild models and simulations of energy yield, system performance and lifecycle cost\nCan use data software, tools and understand the usage of AI in workflow.\nProficient in English, both written and spoken'),

('LGCSL',
 'LEGAL COUNSEL (LGCSL)',
 'Provides legal advice and support across the company''s renewable energy projects and operations.',
 80000, 80000,
 'Chief Operating Officer (COO)',
 'Advise on land acquisition, leases, easements and grid connection agreements.\nMonitor changes in energy law, subsidies, tax incentives and renewable energy policy, and advise on their impact.\nManage disputes, claims and insurance matters, and coordinate outside lawyers.\nEnsure compliance with corporate governance, anti-corruption, data protection and health and safety rules.\nTrain internal teams on legal risks and contract management.',
 'Law degree and admission to the bar or a recognized professional qualification in the relevant jurisdiction.\n3-5 years of experience in commercial, energy, infrastructure or project finance law.\nExperience drafting and negotiating complex commercial contracts.\nStrong analytical, negotiation and communication skills, including explaining legal issues to non-lawyers.\nProficient in at least English and French, both written and spoken.'),

('ENTRD',
 'ENERGY TRADER (ENTRD)',
 'Buys and sells electricity and related energy products to maximize the value of the company''s renewable generation while managing market risk.',
 90000, 90000,
 'Chief Operating Officer (COO)',
 'Trade power on day-ahead, intraday and forward markets to sell the company''s renewable output at the best available price.\nForecast generation, demand and prices, and adjust trading positions as weather and market conditions change.\nMonitor and manage market, credit and volume risk within approved trading limits.\nTrade renewable energy certificates, guarantees of origin and carbon credits where applicable.\nWork with asset managers, operations and project teams on plant availability and balancing needs.\nReport on trading performance, positions and market trends to management.',
 'Bachelor''s degree in finance, economics, engineering, mathematics or a related field.\n2-4 years of experience in energy trading, power markets or commodity trading.\nSolid understanding of electricity markets, balancing mechanisms and price drivers.\nStrong analytical and quantitative skills, with proficiency in Excel and Python or similar tools.\nAbility to make fast decisions under pressure and communicate clearly with technical and commercial teams.\nProficient in English, both written and spoken.');
