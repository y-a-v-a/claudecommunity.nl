-- Meetups from December 2025 onwards, taken from the public Luma event pages
-- and from https://github.com/y-a-v-a/claude-code-meetup.
-- Safe to run repeatedly: rows are matched on slug and updated in place.
-- Times are local (Europe/Amsterdam).

INSERT INTO meetups (slug, title, location, city, image, luma_url, starts_at, ends_at, summary) VALUES
    ('2025-12-11-amsterdam',
     'Claude Code Meetup Amsterdam',
     'The Social Hub Amsterdam City, Wibautstraat 129',
     'Amsterdam',
     NULL,
     'https://luma.com/c9x9se7c',
     '2025-12-11 19:00:00', '2025-12-11 21:30:00',
     'Where it started: the first Claude Code meetup in Amsterdam. Vincent Bruijn talked about Claude Code flavours and strategies, Daniel de Vos shared how his studio turns ideas into prototypes in hours, and Eugene Ter-Avakyan told the story of building an app from A to Z with AI. A member of the Anthropic team joined for a live Q&A.'),

    ('2026-02-19-amsterdam',
     'Claude Code 1 Year Old!',
     'The Social Hub Amsterdam City, Wibautstraat 129',
     'Amsterdam',
     '2026-02-19-amsterdam.webp',
     'https://luma.com/08wx9g7q',
     '2026-02-19 19:00:00', '2026-02-19 21:30:00',
     'The second Amsterdam edition fell in the week of Claude Code''s first birthday. A look back at how it grew from a rigid research preview into a principled autonomous agent, reflections on a year of vibe coding, a Bob Ross-inspired coding agent, and why your configuration deserves some care.'),

    ('2026-03-27-groningen',
     'Code /w Claude: Workshop',
     'NP3, Hofstraat 21',
     'Groningen',
     '2026-03-27-groningen.webp',
     'https://luma.com/45i5w55s',
     '2026-03-27 19:30:00', '2026-03-27 21:30:00',
     'The community''s first trip north, hosted by cultural platform NP3. An introduction to Claude and Claude Code, followed by a hands-on workshop on coding strategies, prompting and skills, all with a touch of algorithmic art, sound and noise. Laptops and instruments welcome.'),

    ('2026-04-03-amsterdam',
     'Claude Code for Developers',
     'The Social Hub Amsterdam City, Wibautstraat 129',
     'Amsterdam',
     '2026-04-03-amsterdam.webp',
     'https://luma.com/t03vh53s',
     '2026-04-03 19:00:00', '2026-04-03 21:30:00',
     'Third Amsterdam edition, aimed at people already deep into Claude Code. On the programme: skills and progressive disclosure, custom agents for specialist sub-tasks, and the then brand-new channels feature for running Claude Code as an always-on assistant.'),

    ('2026-05-06-enschede',
     'Claude for Everyone',
     'BetterBe, Auke Vleerstraat 140 E',
     'Enschede',
     '2026-05-06-enschede.webp',
     'https://luma.com/ip4borf0',
     '2026-05-06 16:00:00', '2026-05-06 19:00:00',
     'The first Claude Community meetup in Enschede, hosted at BetterBe. An afternoon for a general audience: a tour of the touchpoints to Anthropic''s tools, followed by community talks on enterprise challenges, prototyping with Claude and more.'),

    ('2026-05-20-eindhoven',
     'Claude for Developers, Founders, Product Managers and Operators',
     'Pipple, Gashouder 36B',
     'Eindhoven',
     '2026-05-20-eindhoven.webp',
     'https://luma.com/j7szyy1x',
     '2026-05-20 19:00:00', '2026-05-20 21:30:00',
     'The first Claude Community meetup in Eindhoven, with registration closing early due to popular demand. Community talks covered shipping with Claude, engineering the feedback loop, Claude''s Constitution, MCP in Claude Desktop and going from idea to PRD.'),

    ('2026-06-18-amsterdam',
     'Community Talks: 4th Amsterdam edition',
     'The Social Hub Amsterdam City, Wibautstraat 129',
     'Amsterdam',
     '2026-06-18-amsterdam.webp',
     'https://luma.com/0kg00g4r',
     '2026-06-18 19:00:00', '2026-06-18 21:30:00',
     'A wider mix of voices for the fourth Amsterdam edition. Elie Mietkiewicz showed Tribumap, Aike Müller explained how he spent 2.5 hours and fired a SaaS vendor, Anna Sheronova let Claude run her SEO, Vincent Bruijn introduced an autonomous art agent, and Amit Prusty asked why every session is Groundhog Day for your AI.'),

    ('2026-09-10-eindhoven',
     'Claude Eindhoven #2: Claude 4 Starters',
     'Pipple, Gashouder 36B',
     'Eindhoven',
     '2026-09-10-eindhoven.webp',
     'https://luma.com/claude-54i8',
     '2026-09-10 19:00:00', '2026-09-10 21:30:00',
     'Back at Pipple, hosted together with Jeroen de Haas. A hands-on introduction for people who are curious about Claude but not sure where to start: the fundamentals, real-world use and live demos, including the talk "From First Prompt to Skills".'),

    ('2026-10-09-amsterdam',
     'Introduction to Claude for Business',
     'A''DAM Tower, Press Room, Overhoeksplein 1',
     'Amsterdam',
     NULL,
     'https://luma.com/claude-dhqg',
     '2026-10-09 18:00:00', '2026-10-09 20:30:00',
     'An evening for founders, operators and the people who drive AI adoption inside a company. John Ferguson on where to start and who to give Claude to first, Vincent Bruijn on spotting the hidden AI vanguards among your colleagues, and Mo Javadi of NewCold on building tools for a sales team with Claude Code.'),

    ('2026-10-29-amsterdam',
     'Claude Community Meetup #5',
     'ML6 Amsterdam',
     'Amsterdam',
     '2026-10-29-amsterdam.webp',
     'https://luma.com/claude-rtuf',
     '2026-10-29 19:00:00', '2026-10-29 21:30:00',
     'The fifth Amsterdam edition, hosted at ML6 together with Roman Pronskiy. Community talks by Lotte Nederhorst of ML6, Nicolas Griffioen, Yehor Dolynskyi, and Ricardo López and José Lomelí, followed by Q&A and drinks.'),

    ('2026-11-19-eindhoven',
     'Eindhoven #3: Claude Meetup',
     'Pipple, Gashouder 36B',
     'Eindhoven',
     NULL,
     'https://luma.com/claude-2nuf',
     '2026-11-19 19:00:00', '2026-11-19 21:30:00',
     'How is the Brainport region actually using Claude? Local builders show what they make with Claude every day, from high-tech industry to the football pitch. With a keynote and live demo by Ruud van Elk, Head of Sport Science and Analytics at PSV. Doors open at 18:30. This edition is sold out.'),

    ('2026-12-09-amsterdam',
     'Claude Community "Year in Review"',
     'Venue to be announced, within the A10 ring',
     'Amsterdam',
     NULL,
     'https://luma.com/claude-x37l',
     '2026-12-09 19:00:00', '2026-12-09 21:30:00',
     'One year of Claude Community events in the Netherlands, and what a year it was. An extended meetup that combines talks with a panel conversation on how the community experienced 2026 in AI and what 2027 could bring. With end-of-year drinks afterwards.')
ON DUPLICATE KEY UPDATE
    title     = VALUES(title),
    location  = VALUES(location),
    city      = VALUES(city),
    image     = VALUES(image),
    luma_url  = VALUES(luma_url),
    starts_at = VALUES(starts_at),
    ends_at   = VALUES(ends_at),
    summary   = VALUES(summary);

-- Who did what. role is 'host' for the ambassadors who organised a meetup
-- and 'speaker' for an ambassador who gave a talk at someone else's meetup;
-- position orders the names within a meetup. Running this again updates role
-- and position of existing links. It never removes a link: to take someone
-- off a meetup, delete the row from meetup_ambassador as well.

-- Vincent Bruijn hosted or co-hosted these.
INSERT INTO meetup_ambassador (meetup_id, ambassador_id, role, position)
SELECT m.id, a.id, 'host', 0
FROM meetups m
JOIN ambassadors a ON a.slug = 'vincent-bruijn'
WHERE m.slug IN (
    '2025-12-11-amsterdam', '2026-02-19-amsterdam', '2026-03-27-groningen',
    '2026-04-03-amsterdam', '2026-05-06-enschede', '2026-05-20-eindhoven',
    '2026-06-18-amsterdam', '2026-09-10-eindhoven', '2026-10-29-amsterdam',
    '2026-11-19-eindhoven', '2026-12-09-amsterdam'
)
ON DUPLICATE KEY UPDATE role = VALUES(role), position = VALUES(position);

INSERT INTO meetup_ambassador (meetup_id, ambassador_id, role, position)
SELECT m.id, a.id, 'host', 1
FROM meetups m
JOIN ambassadors a ON a.slug = 'rogier-muller'
WHERE m.slug IN ('2026-02-19-amsterdam', '2026-04-03-amsterdam')
ON DUPLICATE KEY UPDATE role = VALUES(role), position = VALUES(position);

-- John Ferguson hosted this one; Vincent Bruijn was invited to give a talk.
INSERT INTO meetup_ambassador (meetup_id, ambassador_id, role, position)
SELECT m.id, a.id, 'host', 0
FROM meetups m
JOIN ambassadors a ON a.slug = 'john-ferguson'
WHERE m.slug IN ('2026-10-09-amsterdam')
ON DUPLICATE KEY UPDATE role = VALUES(role), position = VALUES(position);

INSERT INTO meetup_ambassador (meetup_id, ambassador_id, role, position)
SELECT m.id, a.id, 'speaker', 1
FROM meetups m
JOIN ambassadors a ON a.slug = 'vincent-bruijn'
WHERE m.slug IN ('2026-10-09-amsterdam')
ON DUPLICATE KEY UPDATE role = VALUES(role), position = VALUES(position);
