CREATE TABLE IF NOT EXISTS votes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id VARCHAR(255) NOT NULL,
    choix ENUM('oui','non') NOT NULL,
    UNIQUE KEY uniq_vote (user_id)
);