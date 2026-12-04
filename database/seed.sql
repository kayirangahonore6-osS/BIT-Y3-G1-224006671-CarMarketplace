USE car_marketplace;
-- Seeded demo accounts are for local testing; change their passwords before deployment.
INSERT INTO users (username, email, password_hash, role) VALUES
('admin',   'admin@carmarket.rw',   '$2y$10$EXJxMYnYyf/.0p1JG6oO1.R6XDZvosLHx1IRz7TNXX9YJPp1fwH.u', 'admin'),
('kigali_motors', 'sales@kigalimotors.rw', '$2y$10$9cA6337/CSHxLKl2srmJ6e5K6gmgyN3833cdzGVFlmm8uvmSiM6Ry', 'seller'),
('honore',  'honore@carmarket.rw',  '$2y$10$9cA6337/CSHxLKl2srmJ6e5K6gmgyN3833cdzGVFlmm8uvmSiM6Ry', 'seller'),
('aline',   'aline@carmarket.rw',   '$2y$10$ys/9gAaHG6C2M.aZdrjy2uvaaVFyGIRCmee3EVY/WAYqyVf9Y.mB6', 'buyer');

INSERT INTO cars (seller_id, make, model, year, price, mileage, status, description, image) VALUES
(2, 'Toyota',  'RAV4',        2016, 14500000, 98000,  'available', 'One owner, full service history, clean interior.', 'demo-cars/sample-suv.jpg'),
(2, 'Toyota',  'Corolla',     2012,  6800000, 143000, 'available', 'Fuel efficient, new tyres, ideal for city use.', 'demo-cars/sample-panamera.jpg'),
(2, 'Suzuki',  'Swift',       2018,  7900000, 61000,  'available', 'Manual, low mileage, air conditioning works perfectly.', 'demo-cars/sample-hatchback.jpg'),
(3, 'Honda',   'CR-V',        2015, 12200000, 112000, 'available', 'Automatic, reverse camera, leather seats.', 'demo-cars/sample-suv.jpg'),
(3, 'Nissan',  'X-Trail',     2014,  9800000, 130000, 'available', 'Well kept family SUV, 4WD, recently serviced.', 'demo-cars/sample-suv.jpg'),
(3, 'Mazda',   'Demio',       2013,  5200000, 99000,  'sold',      'Compact hatchback, sold to a returning customer.', 'demo-cars/sample-hatchback.jpg'),
(2, 'Hyundai', 'Tucson',      2017, 13900000, 76000,  'available', 'Diesel, push-start, Bluetooth audio.', 'demo-cars/sample-suv.jpg'),
(3, 'Toyota',  'Land Cruiser Prado', 2011, 21000000, 175000, 'hidden', 'Hidden while photos are being updated.', 'demo-cars/sample-suv.jpg');

INSERT INTO cars (seller_id, make, model, year, price, mileage, status, description, image) VALUES
(2, 'Toyota', 'Harrier',          2018, 23500000,  72000, 'available', 'Comfortable family SUV with automatic transmission and a clean interior.', 'demo-cars/sample-suv.jpg'),
(3, 'Toyota', 'Premio',           2014, 10500000, 116000, 'available', 'Reliable sedan with a spacious cabin and a well-maintained engine.', 'demo-cars/sample-panamera.jpg'),
(2, 'Toyota', 'Vitz',             2015,  6900000,  68000, 'available', 'Compact and economical city car with working air conditioning.', 'demo-cars/sample-hatchback.jpg'),
(3, 'Toyota', 'Hiace',            2012, 14800000, 180000, 'available', 'Practical passenger van with a roomy interior and dependable performance.', 'demo-cars/sample-suv.jpg'),
(2, 'Toyota', 'Hilux',            2017, 27000000,  89000, 'available', 'Strong pickup suited to work and long-distance travel.', 'demo-cars/sample-suv.jpg'),
(3, 'Honda',  'Fit',              2016,  7800000,  68000, 'available', 'Fuel-saving hatchback with flexible cargo space and a smooth drive.', 'demo-cars/sample-hatchback.jpg'),
(2, 'Honda',  'Vezel',            2018, 17500000,  70000, 'available', 'Modern crossover with a comfortable ride and useful safety features.', 'demo-cars/sample-suv.jpg'),
(3, 'Nissan', 'Note',             2015,  6500000,  81000, 'available', 'Easy-to-drive compact car with a practical and spacious cabin.', 'demo-cars/sample-hatchback.jpg'),
(2, 'Nissan', 'Patrol',           2013, 32000000, 142000, 'available', 'Large 4WD SUV offering generous passenger space and road presence.', 'demo-cars/sample-suv.jpg'),
(3, 'Subaru', 'Forester',         2016, 15900000,  94000, 'available', 'Versatile all-wheel-drive SUV, suitable for city and country roads.', 'demo-cars/sample-suv.jpg'),
(2, 'Mitsubishi', 'Pajero',       2012, 18500000, 138000, 'available', 'Capable 4WD with a comfortable cabin for family trips.', 'demo-cars/sample-suv.jpg'),
(3, 'Kia',    'Sportage',         2017, 14500000,  83000, 'available', 'Well-equipped crossover with a roomy interior and comfortable seating.', 'demo-cars/sample-suv.jpg'),
(2, 'Hyundai', 'Elantra',         2016, 10900000,  91000, 'available', 'Efficient sedan with a clean finish and comfortable daily driving.', 'demo-cars/sample-panamera.jpg'),
(3, 'Mercedes-Benz', 'C-Class',   2015, 21500000,  87000, 'available', 'Premium sedan with a refined interior and smooth automatic transmission.', 'demo-cars/sample-audi-detail.jpg'),
(2, 'BMW',    '3 Series',         2016, 24500000,  79000, 'available', 'Sporty executive sedan with a clean interior and responsive handling.', 'demo-cars/sample-audi-detail.jpg'),
(3, 'Volkswagen', 'Golf',         2017, 11500000,  74000, 'available', 'Practical hatchback with a comfortable ride and good fuel economy.', 'demo-cars/sample-hatchback.jpg'),
(2, 'Ford',   'Ranger',           2018, 24900000,  96000, 'available', 'Durable pickup with a spacious cabin and useful cargo bed.', 'demo-cars/sample-suv.jpg'),
(3, 'Chevrolet', 'Camaro',        2015, 29500000,  62000, 'available', 'Eye-catching sports coupe with a powerful look and distinctive styling.', 'demo-cars/sample-camaro-blue.jpg'),
(2, 'Porsche', 'Panamera',        2014, 36000000,  68000, 'available', 'Luxury four-door sports car with elegant styling and a premium cabin.', 'demo-cars/sample-panamera.jpg'),
(3, 'Ferrari', '458 Italia',      2012, 95000000,  38000, 'available', 'Rare high-performance sports car with dramatic styling.', 'demo-cars/sample-ferrari.jpg');

INSERT INTO enquiries (car_id, buyer_name, buyer_phone, message, status) VALUES
(1, 'Aline Uwase',   '0788123456', 'Is the price negotiable? I can view it this weekend.', 'new'),
(1, 'Eric Mugisha',  '0722987654', 'Does it come with spare keys and logbook?', 'handled'),
(4, 'Claire Ineza',  '0731456789', 'Can I test drive on Monday morning?', 'new');

INSERT INTO reports (car_id, reported_by, reason, status) VALUES
(5, 4, 'Photos do not match the description given by the seller.', 'open'),
(2, 4, 'Listed price looks like a scam compared to similar cars.', 'dismissed');
