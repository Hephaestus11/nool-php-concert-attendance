-- Create Users Table
CREATE TABLE Users (
    UserID INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50),
    email VARCHAR(50),
    phoneNum VARCHAR(50)
);

-- Create Concerts Table
CREATE TABLE Concerts (
    ConcertID INT AUTO_INCREMENT PRIMARY KEY,
    ConcertName VARCHAR(255),
    ArtistName VARCHAR(255),
    ConcertDate DATE,
    Venue VARCHAR(255),
    DateAdded TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create Tickets Table
CREATE TABLE Tickets (
    TicketID INT AUTO_INCREMENT PRIMARY KEY,
    TicketType VARCHAR(50),
    Price DECIMAL(10, 2),
    AddedBy INT,
    ConcertID INT,
    DatePurchased TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 5 records into Users Table
INSERT INTO Users (name, email, phoneNum) VALUES
('Christian PH', 'Christian@gmail.com', '01234567891'),
('Razzie Binz', 'Razzie@gmail.com', '01234567892'),
('Case OH', 'Case@gmail.com', '01234567893'),
('Amara', 'Amara@gmail.com', '01234567894'),
('Jilli Santos', 'Jilli@gmail.com', '01234567895');

-- 5 records into Concerts Table
INSERT INTO Concerts (ConcertName, ArtistName, ConcertDate, Venue) VALUES
('TUGATOG Music Festival', 'Various Artists', '2022-05-03', 'Mall Of Asia Arena'),
('SIGLA Music Festival', 'Various Artists', '2022-07-16', 'Batangas'),
('BRUNO MARS Live in Manila', 'Bruno Mars', '2023-09-24', 'Philippine Arena'),
('The Script', 'The Script', '2025-02-11', 'Araneta Coliseum'),
('SOFT', 'LANY', '2026-06-11', 'Cebu SM Seaside Arena');


-- 5 records into Tickets Table
INSERT INTO Tickets (TicketType, Price, AddedBy, ConcertID) VALUES
('General Admission', 699.00, 1, 1),
('Silver', 1199.00, 2, 2),
('VIP', 1799, 3, 3),
('Gold', 1099.00, 4, 4);
