USE womens_tailoring;

INSERT INTO users (username, email, password_hash, role)
SELECT 'admin', 'admin@example.com',
       '$2y$10$Zqv1gp0ro.h9xQzNnxOel.7oY1trIo6txMekLtLmpD1rFMt1cTZgm',
       'admin'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'admin');

INSERT INTO tailors (full_name, phone, specialty)
SELECT 'Amara Niyonsaba', '+250 788 100 201', 'Evening wear'
WHERE NOT EXISTS (SELECT 1 FROM tailors WHERE phone = '+250 788 100 201');

INSERT INTO tailors (full_name, phone, specialty)
SELECT 'Claudine Uwase', '+250 788 100 202', 'Traditional attire'
WHERE NOT EXISTS (SELECT 1 FROM tailors WHERE phone = '+250 788 100 202');

INSERT INTO customers (full_name, phone, bust_cm, waist_cm, hip_cm, fitting_notes)
SELECT 'Aline Mukamana', '+250 788 200 301', 90, 72, 98, 'Prefers a relaxed fit.'
WHERE NOT EXISTS (SELECT 1 FROM customers WHERE phone = '+250 788 200 301');

INSERT INTO customers (full_name, phone, bust_cm, waist_cm, hip_cm, fitting_notes)
SELECT 'Diane Ingabire', '+250 788 200 302', 86, 68, 94, 'Schedule a fitting before cutting.'
WHERE NOT EXISTS (SELECT 1 FROM customers WHERE phone = '+250 788 200 302');

INSERT INTO orders (customer_id, tailor_id, garment_type, amount, due_date, status)
SELECT c.customer_id, t.tailor_id, 'Made-to-measure evening dress', 85000.00, DATE_ADD(CURRENT_DATE, INTERVAL 14 DAY), 'in_progress'
FROM customers c
INNER JOIN tailors t ON t.phone = '+250 788 100 201'
WHERE c.phone = '+250 788 200 301'
  AND NOT EXISTS (
      SELECT 1 FROM orders o
      WHERE o.garment_type = 'Made-to-measure evening dress'
        AND o.customer_id = c.customer_id
  );
