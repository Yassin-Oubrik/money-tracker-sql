UPDATE transactions SET amount =450.50,description = 'Courses supermarché décembre' WHERE id =3;
DELETE FROM transactions WHERE id = 2;
SELECT * FROM transactions;
SELECT * FROM transactions WHERE type = 'income';
SELECT * FROM transactions WHERE type = 'expense';
SELECT * FROM transactions WHERE amount > 500;
SELECT * FROM transactions WHERE transaction_date BETWEEN '2026-10-01' AND '2026-10-31';
SELECT * FROM transactions WHERE category_id =1;
SELECT * FROM transactions WHERE description LIKE '%cinéma%';
SELECT * FROM transactions order by transaction_date,amount ;
SELECT * FROM transactions order by amount DESC LIMIT 5;
SELECT * FROM transactions order by id DESC LIMIT 10;
-- statistiques
SELECT SUM(amount)  from transactions WHERE type = 'income';
SELECT SUM(amount) from transactions WHERE type = 'expense';
SELECT
(SELECT SUM(amount) as total_inc FROM transactions WHERE type = 'income') - (SELECT SUM(amount) as total_exp FROM transactions WHERE type = 'expense');
SELECT COUNT(*) FROM transactions ;
SELECT AVG(amount) FROM transactions WHERE type = 'expense';
SELECT MAX(amount) FROM transactions WHERE type ='expense';
SELECT MIN(amount) FROM transactions WHERE type ='expense';
SELECT SUM(amount) FROM transactions WHERE type = 'expense' AND transaction_date BETWEEN '2026-12-01' AND '2026-12-31';
SELECT SUM(amount) FROM transactions WHERE type = 'income' AND transaction_date BETWEEN '2026-12-01' AND '2026-12-31';