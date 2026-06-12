-- Seeder: Default selfie frame settings and campaign texts
-- Run after migrations 017-020 have been applied.

-- Insert default settings row (only if table is empty)
INSERT INTO `selfie_frame_settings`
    (`is_enabled`, `active_template_id`, `event_date`, `event_venue`, `website_url`, `default_campaign_text`, `allow_text_selection`)
SELECT
    1, NULL,
    'Saturday, July 18, 2026',
    '12/13 Phidel College Street, Isheri-Olofin, Idimu, Lagos State',
    'faithfitness.cardinapoints.com.ng',
    'I''M JOINING THE MOVEMENT',
    1
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `selfie_frame_settings` LIMIT 1);

-- Insert default campaign texts (only if table is empty)
INSERT INTO `selfie_frame_campaign_texts` (`text`, `is_active`, `sort_order`)
SELECT * FROM (
    SELECT 'I''M JOINING THE MOVEMENT' AS t, 1, 1
    UNION ALL
    SELECT 'I WILL BE THERE',               1, 2
    UNION ALL
    SELECT 'SEE YOU AT FAITH & FITNESS RALLY', 1, 3
    UNION ALL
    SELECT 'FIT FOR PURPOSE',                1, 4
) AS v
WHERE NOT EXISTS (SELECT 1 FROM `selfie_frame_campaign_texts` LIMIT 1);
