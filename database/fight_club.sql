CREATE DATABASE IF NOT EXISTS fight_club CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fight_club;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS schedule;
DROP TABLE IF EXISTS trainers;
DROP TABLE IF EXISTS programs;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 phone VARCHAR(30) NULL,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('user','admin') NOT NULL DEFAULT 'user',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE programs (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(80) NOT NULL,
 description TEXT NOT NULL,
 duration SMALLINT UNSIGNED NOT NULL DEFAULT 60
) ENGINE=InnoDB;

CREATE TABLE trainers (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 bio TEXT NULL,
 experience TINYINT UNSIGNED NOT NULL DEFAULT 0,
 program_id INT UNSIGNED NULL,
 CONSTRAINT fk_trainers_program FOREIGN KEY(program_id) REFERENCES programs(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE schedule (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 program_id INT UNSIGNED NOT NULL,
 trainer_id INT UNSIGNED NOT NULL,
 training_date DATE NOT NULL,
 start_time TIME NOT NULL,
 end_time TIME NOT NULL,
 capacity SMALLINT UNSIGNED NOT NULL DEFAULT 12,
 status ENUM('active','cancelled') NOT NULL DEFAULT 'active',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_schedule_program FOREIGN KEY(program_id) REFERENCES programs(id),
 CONSTRAINT fk_schedule_trainer FOREIGN KEY(trainer_id) REFERENCES trainers(id)
) ENGINE=InnoDB;

CREATE TABLE bookings (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 schedule_id INT UNSIGNED NOT NULL,
 user_id INT UNSIGNED NOT NULL,
 status ENUM('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY uq_booking_schedule_user(schedule_id,user_id),
 CONSTRAINT fk_bookings_schedule FOREIGN KEY(schedule_id) REFERENCES schedule(id) ON DELETE CASCADE,
 CONSTRAINT fk_bookings_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO programs(name,description,duration) VALUES
('Бокс','Развитие техники ударов руками, координации, выносливости и общей физической подготовки.',60),
('MMA','Смешанные единоборства: сочетание ударной техники, борьбы и навыков работы в партере.',90),
('Кикбоксинг','Тренировки с использованием ударов руками и ногами, развитие скорости и реакции.',60),
('Муай-тай','Тайский бокс: работа руками, ногами, локтями и коленями, развитие функциональной подготовки.',75);

INSERT INTO trainers(name,bio,experience,program_id) VALUES
('Александр Волков','Тренер по боксу. Помогает освоить базовую технику и совершенствовать ударную подготовку.',8,1),
('Дмитрий Орлов','Тренер по смешанным единоборствам. В занятиях сочетает ударную технику и борьбу.',6,2),
('Максим Соколов','Тренер по кикбоксингу. Основное внимание уделяет технике, скорости и координации.',7,3),
('Илья Миронов','Тренер по муай-тай. Проводит занятия для начинающих и продолжающих спортсменов.',9,4);

-- Демонстрационные занятия на ближайшие дни.
INSERT INTO schedule(program_id,trainer_id,training_date,start_time,end_time,capacity,status) VALUES
(1,1,CURDATE() + INTERVAL 1 DAY,'18:00:00','19:00:00',12,'active'),
(2,2,CURDATE() + INTERVAL 1 DAY,'19:30:00','21:00:00',10,'active'),
(3,3,CURDATE() + INTERVAL 2 DAY,'18:00:00','19:00:00',12,'active'),
(4,4,CURDATE() + INTERVAL 3 DAY,'19:00:00','20:15:00',10,'active'),
(1,1,CURDATE() + INTERVAL 4 DAY,'11:00:00','12:00:00',12,'active'),
(2,2,CURDATE() + INTERVAL 5 DAY,'18:30:00','20:00:00',10,'active');
