-- Add new drivers
INSERT INTO drivers (name) VALUES ('A.SANOY'), ('C.LABRADOR'), ('H.VILLACRUEL'), ('E.VISPERAS'), ('J.CURA');

-- Add new vehicles
INSERT INTO vehicles (plate_number) VALUES ('NIU 7290'), ('MAI 1307'), ('AAI 5604'), ('CRU 674'), ('CDJ 2907'), ('RKJ 123');

-- Add new destinations
INSERT INTO destinations (name) VALUES ('AIRPORT'), ('KASETPHAND'), ('ANJO FARMS'), ('AMHERST'), ('FRABELLE'), ('SURESTE/STA CRUZ'), ('SYSU'), ('URATEX'), ('SHERA'), ('TIGER/SHANGRILA D FORT'), ('IZUMI'), ('FISHER FARM'), ('TIGER'), ('PEARL'), ('SUPREME STEEL'), ('ZENITH'), ('EAST AVE'), ('REBISCO'), ('ZENITH/PUREFOODS');

-- Insert expenses (assuming user_id = 1)
INSERT INTO expenses (date, driver_id, vehicle_id, destination_id, jo_number, total_expenses, actual_liters, fuel_amount, toll_fee, pier_expenses, particulars, repair_amount, meals, load_amount, contingency, contingency_amount, user_id) VALUES
('2025-02-02', (SELECT id FROM drivers WHERE name='A.TOBIAS'), (SELECT id FROM vehicles WHERE plate_number='NIU 7290'), (SELECT id FROM destinations WHERE name='AIRPORT'), '4144', 715.00, 0, 640.00, 0, 0, '', 0, 75.00, 0, '', 0, 1),
('2025-02-01', (SELECT id FROM drivers WHERE name='A.TOBIAS'), (SELECT id FROM vehicles WHERE plate_number='NIU 7290'), (SELECT id FROM destinations WHERE name='AIRPORT'), '4144', 404.00, 0, 254.00, 0, 0, '', 0, 150.00, 0, '', 0, 1),
('2025-02-01', (SELECT id FROM drivers WHERE name='A.TOBIAS'), (SELECT id FROM vehicles WHERE plate_number='MAI 1307'), (SELECT id FROM destinations WHERE name='KASETPHAND'), '4148', 7124.00, 95.97, 5000.00, 1974.00, 0, '', 0, 150.00, 0, '', 0, 1),
('2025-02-02', (SELECT id FROM drivers WHERE name='J.CURA'), (SELECT id FROM vehicles WHERE plate_number='AAI 5604'), (SELECT id FROM destinations WHERE name='ANJO FARMS'), '2705S', 2015.00, 0, 2015.00, 0, 0, '', 0, 0, 0, '', 0, 1),
('2025-02-03', (SELECT id FROM drivers WHERE name='O.DIAMA'), (SELECT id FROM vehicles WHERE plate_number='TWO 384'), (SELECT id FROM destinations WHERE name='AMHERST'), '4041', 2028.00, 0, 2028.00, 0, 0, '', 0, 0, 0, '', 0, 1),
('2025-02-02', (SELECT id FROM drivers WHERE name='A.TOBIAS'), (SELECT id FROM vehicles WHERE plate_number='CRU 674'), (SELECT id FROM destinations WHERE name='FRABELLE'), '900', 522.00, 0, 422.00, 0, 0, '', 0, 100.00, 0, '', 0, 1),
('2025-02-02', (SELECT id FROM drivers WHERE name='O.DIAMA'), (SELECT id FROM vehicles WHERE plate_number='TWO 384'), (SELECT id FROM destinations WHERE name='SURESTE/STA CRUZ'), '3906/002', 1649.49, 23.59, 1409.49, 240.00, 0, '', 0, 0, 0, '', 0, 1),
('2025-02-03', (SELECT id FROM drivers WHERE name='A.SANOY'), (SELECT id FROM vehicles WHERE plate_number='MAI 1307'), (SELECT id FROM destinations WHERE name='SYSU'), '4160', 1422.00, 0, 422.00, 0, 0, '', 0, 0, 0, 'ESCORT NLEX MINDANAO AVE- OVERSIZED LOAD PLATFORM & SMOKE STACK', 1000.00, 1),
('2025-02-01', (SELECT id FROM drivers WHERE name='C.LABRADOR'), (SELECT id FROM vehicles WHERE plate_number='NIU 7290'), (SELECT id FROM destinations WHERE name='URATEX'), '4156', 182.00, 0, 82.00, 0, 0, '', 0, 100.00, 0, '', 0, 1),
('2025-02-06', (SELECT id FROM drivers WHERE name='A.TOBIAS'), (SELECT id FROM vehicles WHERE plate_number='CDJ 2907'), (SELECT id FROM destinations WHERE name='AIRPORT'), '4152', 1401.00, 0, 1326.00, 0, 0, '', 0, 75.00, 0, '', 0, 1),
('2025-02-03', (SELECT id FROM drivers WHERE name='J.CURA'), (SELECT id FROM vehicles WHERE plate_number='AAI 5604'), (SELECT id FROM destinations WHERE name='SHERA'), '4061', 1000.00, 0, 1000.00, 0, 0, '', 0, 0, 0, '', 0, 1),
('2025-02-02', (SELECT id FROM drivers WHERE name='C.LABRADOR'), (SELECT id FROM vehicles WHERE plate_number='NIU 7290'), (SELECT id FROM destinations WHERE name='URATEX'), '4156', 815.00, 0, 815.00, 0, 0, '', 0, 0, 0, '', 0, 1),
('2025-02-02', (SELECT id FROM drivers WHERE name='C.LABRADOR'), (SELECT id FROM vehicles WHERE plate_number='NIU 7290'), (SELECT id FROM destinations WHERE name='TIGER/SHANGRILA D FORT'), '4161/2690s', 2488.00, 0, 2488.00, 0, 0, '', 0, 0, 0, '', 0, 1),
('2025-02-04', (SELECT id FROM drivers WHERE name='A.SANOY'), (SELECT id FROM vehicles WHERE plate_number='MAI 1307'), (SELECT id FROM destinations WHERE name='IZUMI'), '002', 994.00, 0, 844.00, 0, 0, '', 0, 150.00, 0, '', 0, 1),
('2025-02-04', (SELECT id FROM drivers WHERE name='A.TOBIAS'), (SELECT id FROM vehicles WHERE plate_number='RKJ 123'), (SELECT id FROM destinations WHERE name='FISHER FARM'), '2704S', 1000.00, 0, 1000.00, 0, 0, '', 0, 0, 0, '', 0, 1),
('2025-02-05', (SELECT id FROM drivers WHERE name='A.TOBIAS'), (SELECT id FROM vehicles WHERE plate_number='AAI 5604'), (SELECT id FROM destinations WHERE name='AIRPORT'), '4152', 345.00, 0, 270.00, 0, 0, '', 0, 75.00, 0, '', 0, 1),
('2025-02-05', (SELECT id FROM drivers WHERE name='C.LABRADOR'), (SELECT id FROM vehicles WHERE plate_number='NIU 7290'), (SELECT id FROM destinations WHERE name='URATEX'), '4156', 1020.00, 0, 1020.00, 0, 0, '', 0, 0, 0, '', 0, 1),
('2025-02-05', (SELECT id FROM drivers WHERE name='O.DIAMA'), (SELECT id FROM vehicles WHERE plate_number='TWO 384'), (SELECT id FROM destinations WHERE name='TIGER'), '4161', 2040.00, 0, 2040.00, 0, 0, '', 0, 0, 0, '', 0, 1),
('2025-02-05', (SELECT id FROM drivers WHERE name='H.VILLACRUEL'), (SELECT id FROM vehicles WHERE plate_number='TEX 967'), (SELECT id FROM destinations WHERE name='PEARL'), '4143', 5427.00, 0, 4307.00, 0, 0, '', 0, 1120.00, 0, '', 0, 1),
('2025-02-05', (SELECT id FROM drivers WHERE name='A.SANOY'), (SELECT id FROM vehicles WHERE plate_number='MAI 1307'), (SELECT id FROM destinations WHERE name='SUPREME STEEL'), '002', 772.00, 0, 522.00, 0, 0, '', 0, 150.00, 100.00, '', 0, 1),
('2025-02-04', (SELECT id FROM drivers WHERE name='A.CALIBJO'), (SELECT id FROM vehicles WHERE plate_number='CRV 851'), (SELECT id FROM destinations WHERE name='KASETPHAND'), '4148', 7915.00, 90.49, 5000.00, 1015.00, 0, '', 0, 900.00, 0, 'NLEX PATROL OVEROP LOAD UNSAFE LOAD SCREW CONVEYOR', 1000.00, 1),
('2025-02-08', (SELECT id FROM drivers WHERE name='O.DIAMA'), (SELECT id FROM vehicles WHERE plate_number='TWO 384'), (SELECT id FROM destinations WHERE name='TIGER'), '4161', 2573.00, 0, 2013.00, 0, 0, 'WIPER BLADE', 560.00, 0, 0, '', 0, 1),
('2025-02-06', (SELECT id FROM drivers WHERE name='J.CURA'), (SELECT id FROM vehicles WHERE plate_number='RKJ 123'), (SELECT id FROM destinations WHERE name='ZENITH'), '2687S', 1300.00, 0, 1200.00, 0, 0, '', 0, 100.00, 0, '', 0, 1),
('2025-02-06', (SELECT id FROM drivers WHERE name='A.TOBIAS'), (SELECT id FROM vehicles WHERE plate_number='RKJ 123'), (SELECT id FROM destinations WHERE name='URATEX'), '4148', 1401.00, 0, 1401.00, 0, 0, '', 0, 0, 0, '', 0, 1),
('2025-02-07', (SELECT id FROM drivers WHERE name='A.CALIBJO'), (SELECT id FROM vehicles WHERE plate_number='AAI 5604'), (SELECT id FROM destinations WHERE name='EAST AVE'), '', 275.00, 0, 170.00, 0, 0, '', 0, 105.00, 0, '', 0, 1),
('2025-02-05', (SELECT id FROM drivers WHERE name='E.VISPERAS'), (SELECT id FROM vehicles WHERE plate_number='RKJ 123'), (SELECT id FROM destinations WHERE name='REBISCO'), '4164', 585.00, 0, 585.00, 0, 0, '', 0, 0, 0, '', 0, 1),
('2025-02-08', (SELECT id FROM drivers WHERE name='J.CURA'), (SELECT id FROM vehicles WHERE plate_number='NIU 7290'), (SELECT id FROM destinations WHERE name='ZENITH'), '2687S', 0, 0, 2500.00, 0, 0, '', 0, 0, 0, '', 0, 1),
('2025-02-10', (SELECT id FROM drivers WHERE name='J.CURA'), (SELECT id FROM vehicles WHERE plate_number='TZI 240'), (SELECT id FROM destinations WHERE name='ZENITH/PUREFOODS'), '2687/4171', 0, 0, 2772.00, 0, 0, '', 0, 0, 0, '', 0, 1),
('2025-02-10', (SELECT id FROM drivers WHERE name='O.DIAMA'), (SELECT id FROM vehicles WHERE plate_number='TWO 384'), (SELECT id FROM destinations WHERE name='TIGER'), '4161', 0, 0, 1540.00, 0, 0, '', 0, 100.00, 0, '', 0, 1);
