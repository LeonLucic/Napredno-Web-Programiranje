
CREATE DATABASE IF NOT EXISTS radovi_lv1
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE radovi_lv1;

CREATE TABLE IF NOT EXISTS diplomski_radovi (
    ID INT AUTO_INCREMENT PRIMARY KEY,
    naziv_rada VARCHAR(255),
    tekst_rada TEXT,
    link_rada VARCHAR(500),
    oib_tvrtke VARCHAR(11)
);

INSERT INTO diplomski_radovi
(naziv_rada, tekst_rada, link_rada, oib_tvrtke)
VALUES
('Web aplikacija za studente',
 'Izrada web aplikacije koristeci PHP i MySQL.',
 'https://example.com/rad1',
 '12345678901'),

('Sustav za upravljanje podacima',
 'Razvoj sustava za spremanje i obradu podataka.',
 'https://example.com/rad2',
 '12345678902'),

('Mobilna aplikacija',
 'Razvoj mobilne aplikacije za Android.',
 'https://example.com/rad3',
 '12345678903');
