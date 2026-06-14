



create table students(
    id int primary key auto_increment,
    name varchar(255),
    email varchar(100),
    created_at datetime,
    update_at datetime
);


create table schools(
     id int primary key auto_increment,
    name varchar(255),
    email varchar(100),
    phone varchar(100),
    address text
);

insert into schools(name,email,phone,address)values("Feni Polytechnic Institute", "abcd@gmail.com", "000-111-222", "feni"),("Jashore Polytechnic Institute", "abcd@gmail.com", "000-111-222", "Jashore"),("Noakhali Polytechnic Institute", "abcd@gmail.com", "000-111-222", "Noakhali");

  create table employees(
    id int primary key auto_increment,
    name varchar(130),
    designation varchar(130),
    department varchar(50),
    basic_salary Decimal(10,2),
    sales_amount Decimal(10,2),
    commision_rate Decimal(5,2),
    promotion_date date,
    joining_date date
  );

  INSERT INTO employees
(name, designation, department, basic_salary, sales_amount, commision_rate, promotion_date, joining_date)
VALUES
('Rahim Uddin', 'Sales Executive', 'Sales', 30000.00, 150000.00, 5.00, '2025-01-15', '2022-06-01'),
('Karim Ahmed', 'Sales Officer', 'Sales', 28000.00, 120000.00, 4.50, '2024-08-10', '2021-05-12'),
('Nusrat Jahan', 'HR Officer', 'HR', 35000.00, 0.00, 0.00, '2025-03-01', '2020-02-15'),
('Sadia Islam', 'Accountant', 'Accounts', 40000.00, 0.00, 0.00, '2024-11-20', '2019-09-01'),
('Tanvir Hasan', 'Software Engineer', 'IT', 55000.00, 0.00, 0.00, '2025-05-05', '2023-01-10'),
('Mizanur Rahman', 'Sales Manager', 'Sales', 65000.00, 300000.00, 7.50, '2024-07-01', '2018-04-11'),
('Fahim Chowdhury', 'Network Engineer', 'IT', 50000.00, 0.00, 0.00, '2025-02-18', '2022-08-21'),
('Shamima Akter', 'HR Manager', 'HR', 60000.00, 0.00, 0.00, '2024-12-15', '2017-06-05'),
('Arif Hossain', 'Marketing Officer', 'Marketing', 32000.00, 180000.00, 3.50, '2025-04-12', '2021-11-01'),
('Jannatul Ferdous', 'Marketing Manager', 'Marketing', 70000.00, 450000.00, 8.00, '2024-06-10', '2016-03-20'),
('Rasel Mia', 'Junior Developer', 'IT', 38000.00, 0.00, 0.00, '2025-01-01', '2024-02-15'),
('Sabbir Hossain', 'Senior Developer', 'IT', 75000.00, 0.00, 0.00, '2024-09-01', '2019-10-10'),
('Ayesha Siddika', 'Accounts Officer', 'Accounts', 36000.00, 0.00, 0.00, '2025-03-15', '2021-07-01'),
('Mahmudul Hasan', 'Sales Executive', 'Sales', 29000.00, 140000.00, 5.00, '2024-10-05', '2022-01-12'),
('Farzana Yasmin', 'Receptionist', 'Administration', 25000.00, 0.00, 0.00, '2025-02-01', '2023-05-10'),
('Imran Kabir', 'Admin Officer', 'Administration', 33000.00, 0.00, 0.00, '2024-08-25', '2020-12-01'),
('Rifat Hossain', 'Sales Officer', 'Sales', 31000.00, 170000.00, 4.00, '2025-05-01', '2022-09-15'),
('Tasnia Rahman', 'UI/UX Designer', 'IT', 48000.00, 0.00, 0.00, '2024-11-01', '2021-03-18'),
('Sakib Al Hasan', 'Business Analyst', 'IT', 62000.00, 0.00, 0.00, '2025-06-01', '2019-08-01'),
('Mehedi Hasan', 'Digital Marketing Executive', 'Marketing', 34000.00, 200000.00, 4.50, '2025-01-20', '2022-04-25');  

