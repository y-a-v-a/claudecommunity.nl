-- What an ambassador did at a meetup: 'host' (organised or co-organised it)
-- or 'speaker' (gave a talk at a meetup that someone else organised).
-- Existing links were all recorded as hosts; the seeds set the exceptions.

ALTER TABLE meetup_ambassador
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'host' AFTER ambassador_id;
