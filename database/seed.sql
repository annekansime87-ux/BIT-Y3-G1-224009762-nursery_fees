USE nursery_fees;

INSERT INTO users (username, email, password_hash, role) VALUES
('admin', 'admin@nsf.rw', '$2y$10$LwJBLa8Em0Jyq8l7.Z5TwuSuZqxfynZem7ITtt8RdiRkbejyAo7Fu', 'admin');

INSERT INTO parents (full_name, phone, email) VALUES
('Alice Uwase', '0780001001', 'alice@nsf.rw'),
('Bob Mugisha', '0780001002', 'bob@nsf.rw'),
('Claire Ineza', '0780001003', 'claire@nsf.rw');

INSERT INTO pupils (full_name, dob, class_name, parent_id) VALUES
('Maya Uwase', '2021-03-12', 'Baby Class', 1),
('Leo Mugisha', '2020-08-24', 'Middle Class', 2),
('Sara Ineza', '2019-11-05', 'Top Class', 3),
('Noah Mugisha', '2021-01-18', 'Baby Class', 2);

INSERT INTO fees (pupil_id, term, amount_due, amount_paid, status) VALUES
(1, 'Term 1', 150000, 150000, 'Paid'),
(2, 'Term 1', 150000, 75000, 'Partially Paid'),
(3, 'Term 1', 180000, 0, 'Pending'),
(4, 'Term 2', 150000, 150000, 'Paid');
