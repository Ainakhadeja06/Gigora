-- Gigora demo jobs. Import AFTER creating at least one employer account.
-- Existing records are preserved. The script is safe to import again.
-- Dates are relative to the day you import it.
USE gigora;

-- Prefer the employer account suggested during Phase 1, otherwise use
-- the first registered employer. All demo jobs use fictional businesses.
SET @demo_employer = (
    SELECT id FROM users WHERE role = 'employer'
    ORDER BY (email = 'employer@example.com') DESC, id ASC LIMIT 1
);

INSERT INTO jobs
(employer_id, title, company, job_type, location, description, pay_amount, pay_basis, work_date, application_deadline)
SELECT @demo_employer, d.title, d.company, d.job_type, d.location, d.description,
       d.pay_amount, d.pay_basis,
       DATE_ADD(CURDATE(), INTERVAL d.work_days DAY),
       DATE_ADD(CURDATE(), INTERVAL d.deadline_days DAY)
FROM (
    SELECT 'Event Crew' AS title, 'Urban Bloom Events' AS company, 'Gig' AS job_type,
        'Shah Alam, Selangor' AS location,
        'Assist with event setup, registration and guest coordination. Shift: 9:00 AM–5:00 PM. Comfortable working in a team.' AS description,
        100.00 AS pay_amount, 'day' AS pay_basis, 5 AS work_days, 3 AS deadline_days
    UNION ALL SELECT 'Cafe Barista Assistant','Kopi & Co. Cafe','Part-time','Petaling Jaya, Selangor',
        'Prepare simple drinks, serve customers and keep the cafe counter clean. Basic training provided. Morning shift.',12.00,'hour',7,5
    UNION ALL SELECT 'Retail Store Assistant','Luma Retail','Part-time','Klang, Selangor',
        'Help customers, arrange stock and maintain the shop floor. Friendly communication and punctuality required.',90.00,'day',8,6
    UNION ALL SELECT 'Warehouse Packing Crew','Parcel Point Logistics','Gig','Subang Jaya, Selangor',
        'Pack and label parcels, check orders and organise the packing station. Comfortable standing during work.',110.00,'day',4,2
    UNION ALL SELECT 'Product Promoter','Brightline Marketing','Gig','Kuala Lumpur',
        'Introduce products to customers, answer simple questions and distribute samples at a mall booth.',130.00,'day',10,7
    UNION ALL SELECT 'Banquet Service Crew','Saffron Hospitality','Gig','Putrajaya',
        'Assist with table setup, food service and clearing after a private function. Neat attire required.',120.00,'day',6,4
    UNION ALL SELECT 'Data Entry Assistant','Nexa Services','Part-time','Cyberjaya, Selangor',
        'Enter basic records into a spreadsheet, check for errors and organise documents. Basic computer skills required.',15.00,'hour',12,9
    UNION ALL SELECT 'Photography Event Assistant','Frame & Field Studio','Gig','Bangsar, Kuala Lumpur',
        'Assist the photographer with equipment setup and organising event items. No professional camera required.',150.00,'job',11,8
    UNION ALL SELECT 'Kitchen Helper','Dapur Ria Kitchen','Part-time','Puchong, Selangor',
        'Assist with food preparation, packaging and cleaning workstations. Follow food safety instructions.',85.00,'day',9,6
    UNION ALL SELECT 'Cashier Assistant','Mosaic Mart','Part-time','Setia Alam, Selangor',
        'Help with checkout, bag purchases and respond to customer enquiries. Training provided.',11.00,'hour',13,10
    UNION ALL SELECT 'Merchandise Booth Crew','Pop-Up Lane Market','Gig','Bangi, Selangor',
        'Set up a market booth, display merchandise and assist with sales during the weekend market.',105.00,'day',15,12
    UNION ALL SELECT 'Inventory Count Assistant','Stockwise Trading','Gig','Rawang, Selangor',
        'Count inventory, record quantities and flag damaged products. Accuracy and attention to detail required.',95.00,'day',14,11
    UNION ALL SELECT 'Customer Service Assistant','Hello Desk Services','Part-time','Damansara, Selangor',
        'Welcome visitors, respond to simple enquiries and direct them to the correct counter.',13.00,'hour',16,13
    UNION ALL SELECT 'Registration Assistant','Civic Lane Events','Gig','Shah Alam, Selangor',
        'Assist with attendee registration, distribute event materials and coordinate guest enquiries.',80.00,'job',0,0
) AS d
WHERE @demo_employer IS NOT NULL
AND NOT EXISTS (
    SELECT 1 FROM jobs j
    WHERE j.employer_id = @demo_employer AND j.title = d.title AND j.company = d.company
);

-- Verify the selected employer and number of jobs available after import.
SELECT id, name, email FROM users WHERE id = @demo_employer;
SELECT COUNT(*) AS total_jobs FROM jobs;
