CREATE DATABASE IF NOT EXISTS ironpulse_db CHARACTER SET utf8mb4; -- create the database, supports Arabic
USE ironpulse_db; -- work inside it
CREATE TABLE plans ( -- membership plans
  id INT AUTO_INCREMENT PRIMARY KEY, -- unique plan number
  name VARCHAR(30) NOT NULL UNIQUE, -- plan name, no duplicates
  price DECIMAL(6,2) NOT NULL, -- monthly price in dollars
  description VARCHAR(255) NOT NULL -- what is included
); -- end of plans
CREATE TABLE members ( -- sign-up requests
  id INT AUTO_INCREMENT PRIMARY KEY, -- unique member number
  full_name VARCHAR(60) NOT NULL, -- member name
  email VARCHAR(100) NOT NULL UNIQUE, -- one request per email
  phone CHAR(11) NOT NULL, -- Egyptian mobile, 11 digits
  plan_id INT NOT NULL, -- chosen plan
  message VARCHAR(500), -- optional goal
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, -- filled automatically
  FOREIGN KEY (plan_id) REFERENCES plans(id) -- plan_id must exist in plans
); -- end of members
CREATE TABLE products ( -- store items
  id INT AUTO_INCREMENT PRIMARY KEY, -- unique product number
  name VARCHAR(80) NOT NULL, -- product name
  category VARCHAR(20) NOT NULL, -- protein, pre, vit or gear
  price DECIMAL(6,2) NOT NULL, -- price in dollars
  description VARCHAR(255) NOT NULL, -- short text
  image_path VARCHAR(120) NOT NULL -- picture file
); -- end of products
INSERT INTO plans (id, name, price, description) VALUES -- add the three plans
  (1, 'Basic', 25, 'Gym floor and locker room access, 1 fitness assessment.'), -- Basic plan
  (2, 'Pro', 45, 'Everything in Basic, group classes, pool, sauna, 2 trainer sessions per month, 5% store discount.'), -- Pro plan
  (3, 'VIP', 75, 'Everything in Pro, 8 trainer sessions per month, personal locker, 10% store discount.'); -- VIP plan
INSERT INTO products (name, category, price, description, image_path) VALUES -- add the eight products
  ('Whey Protein 2 kg', 'protein', 49.99, 'Fast absorbing protein for after your workout.', 'images/protein.svg'), -- Whey Protein 2 kg
  ('Creatine Monohydrate 300 g', 'protein', 24.99, 'Pure creatine to support strength and power.', 'images/creatine.svg'), -- Creatine Monohydrate 300 g
  ('Pre-Workout Energy', 'pre', 29.99, 'Energy and focus before heavy sessions.', 'images/preworkout.svg'), -- Pre-Workout Energy
  ('Daily Multivitamin', 'vit', 14.99, 'Covers the basics for active people.', 'images/vitamins.svg'), -- Daily Multivitamin
  ('Protein Shaker 700 ml', 'gear', 7.99, 'Leak-proof shaker with a mixing ball.', 'images/shaker.svg'), -- Protein Shaker 700 ml
  ('Training Gloves', 'gear', 29.99, 'Padded gloves for bag work and sparring.', 'images/gloves.svg'), -- Training Gloves
  ('Lifting Belt', 'gear', 34.99, 'Back support for heavy squats and deadlifts.', 'images/belt.svg'), -- Lifting Belt
  ('Resistance Bands Set', 'gear', 16.99, 'Three bands for warm-ups and home workouts.', 'images/bands.svg'); -- Resistance Bands Set
