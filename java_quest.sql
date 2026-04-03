-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 02, 2026 at 09:42 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `java_quest`
--

-- --------------------------------------------------------

--
-- Table structure for table `progress`
--

CREATE TABLE `progress` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `current_level` int(11) DEFAULT 1,
  `current_score` int(11) DEFAULT 0,
  `last_played` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `lives` int(11) DEFAULT 3
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `progress`
--

INSERT INTO `progress` (`id`, `user_id`, `current_level`, `current_score`, `last_played`, `lives`) VALUES
(6, 6, 1, 0, '2026-03-24 07:44:47', 3),
(7, 7, 1, 0, '2026-03-24 07:43:25', 3);

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` int(11) NOT NULL,
  `level` int(11) NOT NULL,
  `question_text` text NOT NULL,
  `choice_a` varchar(255) NOT NULL,
  `choice_b` varchar(255) NOT NULL,
  `choice_c` varchar(255) NOT NULL,
  `choice_d` varchar(255) NOT NULL,
  `correct_choice` char(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `level`, `question_text`, `choice_a`, `choice_b`, `choice_c`, `choice_d`, `correct_choice`) VALUES
(1, 1, 'Which data type is used to create a variable that should store text?', 'String', 'myString', 'Txt', 'string', 'a'),
(2, 1, 'How do you create a variable with the numeric value 5?', 'x = 5;', 'int x = 5;', 'num x = 5', 'float x = 5;', 'b'),
(3, 2, 'Which method can be used to find the length of a string?', 'getSize()', 'length()', 'len()', 'size()', 'b'),
(4, 2, 'What is the correct way to create an object called myObj of MyClass?', 'class myObj = new MyClass();', 'MyClass myObj = new MyClass();', 'new myObj = MyClass();', 'class MyClass = new myObj();', 'b'),
(5, 1, 'What is the correct syntax to output \"Hello World\" in Java?', 'print(\"Hello World\");', 'System.out.println(\"Hello World\");', 'echo \"Hello World\";', 'Console.WriteLine(\"Hello World\");', 'b'),
(6, 1, 'Which data type is used to store whole numbers in Java?', 'String', 'float', 'int', 'boolean', 'c'),
(7, 1, 'How do you insert single-line comments in Java?', '# This is a comment', '/* This is a comment', '// This is a comment', '', 'c'),
(8, 2, 'Which of these is NOT a valid Java keyword?', 'class', 'public', 'void', 'string', 'd'),
(9, 2, 'What is the default value of a boolean variable in Java?', 'true', 'false', '0', 'null', 'b'),
(10, 3, 'Which operator is used to compare two values for equality?', '=', '==', '!=', '===', 'b'),
(11, 3, 'How do you find the length of an array named \"myArray\"?', 'myArray.length()', 'myArray.size', 'myArray.length', 'myArray.size()', 'c'),
(12, 4, 'What does the \"static\" keyword mean in a method signature?', 'The method cannot be changed.', 'The method belongs to the class, not an object.', 'The method returns a constant value.', 'The method runs immediately on startup.', 'b'),
(13, 4, 'Which loop is guaranteed to execute at least once?', 'for loop', 'while loop', 'do-while loop', 'foreach loop', 'c'),
(14, 5, 'What is the concept of wrapping data and methods into a single unit called?', 'Inheritance', 'Polymorphism', 'Abstraction', 'Encapsulation', 'd'),
(15, 6, 'Which keyword is used to inherit a class in Java?', 'implements', 'inherits', 'extends', 'super', 'c'),
(16, 7, 'What happens if an exception is not caught in a Java program?', 'The compiler fixes it automatically.', 'The program terminates abnormally.', 'The program ignores it and continues.', 'It returns a null value.', 'b'),
(17, 8, 'Which of these collections does NOT allow duplicate elements?', 'ArrayList', 'LinkedList', 'HashSet', 'Vector', 'c'),
(18, 9, 'What is the main purpose of Garbage Collection in Java?', 'To delete unused variables from code.', 'To free memory by destroying unreachable objects.', 'To compile the code faster.', 'To prevent SQL injection.', 'b'),
(19, 10, 'Can an interface in Java 8+ have implemented methods?', 'No, never.', 'Yes, but only if they are marked as \"default\" or \"static\".', 'Yes, all methods can be implemented.', 'Yes, but only in abstract classes.', 'b');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` enum('user','admin') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `created_at`, `role`) VALUES
(6, 'Admin', '$2y$10$0qWpbkmDZXTZ5sxf4b9nc.GyxSkF4ro8rRCyiMrLBRjQ2peEvNfRy', '2026-03-24 07:43:04', 'admin'),
(7, 'Adrian', '$2y$10$oq.NhNEkgEmPdIODzvUHX.OD/8Qj2OX0nPcxOOc2xZeR/le80juUu', '2026-03-24 07:43:25', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `progress`
--
ALTER TABLE `progress`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `progress`
--
ALTER TABLE `progress`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `progress`
--
ALTER TABLE `progress`
  ADD CONSTRAINT `progress_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
