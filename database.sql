-- Import this file into an empty database (e.g. "stayease").

CREATE TABLE IF NOT EXISTS rooms (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  room_type VARCHAR(60) NOT NULL,
  description TEXT NOT NULL,
  capacity INT NOT NULL DEFAULT 2,
  price_per_night DECIMAL(10,2) NOT NULL,
  image_class VARCHAR(40) NOT NULL DEFAULT 'room-one',
  is_active TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE IF NOT EXISTS reservations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  room_id INT NOT NULL,
  customer_name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL,
  phone VARCHAR(40) NOT NULL,
  checkin DATE NOT NULL,
  checkout DATE NOT NULL,
  guests INT NOT NULL,
  total_price DECIMAL(10,2) NOT NULL,
  status ENUM('Confirmed','Cancelled') NOT NULL DEFAULT 'Confirmed',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_reservation_room FOREIGN KEY (room_id) REFERENCES rooms(id)
);

INSERT INTO rooms (name, room_type, description, capacity, price_per_night, image_class) VALUES
('Deluxe King Room', 'DELUXE', 'A calm and spacious room with a king-size bed and a comfortable sitting area.', 2, 145.00, 'room-one'),
('City View Twin Room', 'CITY VIEW', 'A bright room with two beds and beautiful views across the city.', 2, 125.00, 'room-two'),
('Family Suite', 'SUITE', 'Extra space for the whole family, with a separate lounge area.', 4, 210.00, 'room-three'),
('Premium Double Room', 'PREMIUM', 'A thoughtfully appointed room with premium bedding and modern amenities.', 2, 175.00, 'room-four');
