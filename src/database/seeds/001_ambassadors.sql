-- Ambassadors known from the public Luma event pages.
-- Safe to run repeatedly: rows are matched on slug and updated in place.

INSERT INTO ambassadors (slug, name, linkedin_url, discipline, city) VALUES
    ('vincent-bruijn', 'Vincent Bruijn', 'https://www.linkedin.com/in/vincentbruijn/', 'Claude for Developers', 'Amsterdam'),
    ('john-ferguson',  'John Ferguson',  'https://www.linkedin.com/in/iamirish/',      'Claude for Business',   'Amsterdam'),
    ('rogier-muller',  'Rogier Muller',  'https://www.linkedin.com/in/rogyr/',         'Claude for Developers', 'Amsterdam')
ON DUPLICATE KEY UPDATE
    name         = VALUES(name),
    linkedin_url = VALUES(linkedin_url),
    discipline   = VALUES(discipline),
    city         = VALUES(city);
