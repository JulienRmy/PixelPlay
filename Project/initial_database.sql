DROP DATABASE IF EXISTS project;
CREATE DATABASE IF NOT EXISTS project;
USE project;
DROP TABLE IF EXISTS user;
DROP TABLE IF EXISTS business;

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `sexe` char(1) DEFAULT NULL,
  `nom` varchar(30) DEFAULT NULL,
  `prenom` varchar(30) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(250) DEFAULT NULL,
  `type` varchar(10) DEFAULT NULL,
  `rib` varchar(50) DEFAULT NULL,
  `siret` varchar(50) DEFAULT NULL,
  `adresse` varchar(100) DEFAULT NULL,
  `entreprise` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
	
INSERT INTO `user` (`user_id`, `sexe`, `nom`, `prenom`, `email`, `password`, `type`, `rib`, `siret`, `adresse`, `entreprise`) VALUES
(1, 'H', 'Remy', 'Julien', 'julien.remy719@gmail.com', '123', 'Admin', '9338710672556392801733671', '123', '', ''),
(13, 'H', 'Khatiri', 'Mohamed', 'mkhatiri62@gmail.com', '$2y$10$8YNrPc9U9d9y7XoolwGMEujPfIuqSW4U7SMmUTBbXdQ4gPOm7aifm', 'Client', '', '', '', '');

