CREATE DATABASE IF NOT EXISTS POLL;
USE POLL;

CREATE TABLE IF NOT EXISTS survey_responses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    visit_path VARCHAR(255),
    visit_path_other VARCHAR(255),
    purpose TEXT, -- Store as JSON or comma separated string
    first_impression VARCHAR(255),
    findability VARCHAR(255),
    useful_content TEXT,
    desired_features TEXT, -- Store as JSON or comma separated string
    desired_features_other VARCHAR(255),
    recommendation_score INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
