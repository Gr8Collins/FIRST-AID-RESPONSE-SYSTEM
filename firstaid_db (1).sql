-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 25, 2025 at 03:39 AM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 7.4.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `firstaid_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(10) NOT NULL,
  `username` varchar(10) NOT NULL,
  `password` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `ailment_tab`
--

CREATE TABLE `ailment_tab` (
  `ailment_id` int(11) NOT NULL,
  `ailment_name` varchar(100) NOT NULL,
  `symptoms` text NOT NULL,
  `treatment` text NOT NULL,
  `severity` enum('mild','moderate','severe') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `ailment_tab`
--

INSERT INTO `ailment_tab` (`ailment_id`, `ailment_name`, `symptoms`, `treatment`, `severity`) VALUES
(1, 'Fever', 'Elevated body temperature (above 100.4°F/38°C), chills, sweating, headache, muscle aches', 'Rest, drink fluids, take acetaminophen or ibuprofen to reduce fever, cool compresses', 'mild'),
(2, 'Common Cold', 'Runny nose, sore throat, cough, congestion, mild headache, sneezing', 'Rest, fluids, over-the-counter cold medicines, throat lozenges, steam inhalation', 'mild'),
(3, 'Flu (Influenza)', 'High fever, body aches, fatigue, dry cough, headache, chills', 'Rest, fluids, antiviral medications if early, pain relievers for fever/aches', 'moderate'),
(4, 'Food Poisoning', 'Nausea, vomiting, diarrhea, stomach cramps, fever', 'Stay hydrated with clear fluids, BRAT diet (bananas, rice, applesauce, toast), rest', 'moderate'),
(5, 'Minor Burns', 'Red skin, swelling, pain, possible blisters (for second-degree burns)', 'Cool with running water for 10-15 minutes, apply aloe vera or burn ointment, cover loosely', 'mild'),
(6, 'Cuts and Scrapes', 'Bleeding, pain, possible visible wound', 'Clean with soap and water, apply antibiotic ointment, cover with bandage', 'mild'),
(7, 'Sprains', 'Pain, swelling, bruising, difficulty moving joint', 'RICE method (Rest, Ice, Compression, Elevation), pain relievers', 'moderate'),
(8, 'Sunburn', 'Red, painful skin that feels warm to touch, possible blisters in severe cases', 'Cool compresses, aloe vera gel, stay hydrated, pain relievers if needed', 'mild'),
(9, 'Allergic Reactions (Mild)', 'Itchy eyes, sneezing, rash, mild swelling', 'Antihistamines, cool compresses for itching, avoid allergen', 'mild'),
(10, 'Heartburn', 'Burning sensation in chest, sour taste in mouth, discomfort after eating', 'Antacids, avoid spicy/fatty foods, don\'t lie down after eating', 'mild'),
(11, 'Constipation', 'Infrequent bowel movements, hard stools, bloating, discomfort', 'Increase fiber and water intake, mild laxatives if needed, exercise', 'mild'),
(12, 'Diarrhea', 'Loose, watery stools, abdominal cramps, possible dehydration', 'Stay hydrated, BRAT diet, avoid dairy/fatty foods, consider anti-diarrheal if prolonged', 'moderate'),
(13, 'Headache', 'Pain in head, tension around temples or neck', 'Rest in dark room, hydration, pain relievers, cold compress on forehead', 'mild'),
(14, 'Migraine', 'Severe headache often with nausea, sensitivity to light/sound, visual disturbances', 'Rest in dark quiet room, migraine medications, cold compress, hydration', 'moderate'),
(15, 'Earache', 'Pain in ear, possible fluid drainage, hearing difficulty', 'Warm compress, pain relievers, avoid inserting objects in ear', 'moderate'),
(16, 'Sore Throat', 'Pain when swallowing, scratchy throat, possible swollen glands', 'Warm salt water gargle, throat lozenges, stay hydrated, pain relievers', 'mild'),
(17, 'Nosebleed', 'Bleeding from one or both nostrils', 'Sit upright, pinch nose for 10-15 minutes, lean forward slightly', 'mild'),
(18, 'Insect Bites/Stings', 'Redness, swelling, itching, pain at site', 'Remove stinger if present, clean area, apply cold compress, antihistamine for itching', 'mild'),
(19, 'Poison Ivy/Oak', 'Itchy red rash, bumps, possible blisters', 'Wash area immediately, calamine lotion, cool compresses, oral antihistamines', 'mild'),
(20, 'Motion Sickness', 'Nausea, vomiting, dizziness, sweating', 'Focus on horizon, fresh air, over-the-counter motion sickness medications', 'mild'),
(21, 'Toothache', 'Pain in tooth or jaw, sensitivity to hot/cold', 'Rinse with warm salt water, floss to remove trapped food, pain relievers, see dentist', 'moderate'),
(22, 'UTI (Urinary Tract Infection)', 'Burning during urination, frequent urges, cloudy urine', 'Drink plenty of water, cranberry juice, see doctor if symptoms persist', 'moderate'),
(23, 'Asthma Attack (Mild)', 'Wheezing, shortness of breath, chest tightness', 'Use prescribed inhaler, sit upright, slow deep breaths, seek help if severe', 'moderate'),
(24, 'Dehydration', 'Dry mouth, fatigue, dizziness, dark urine', 'Drink fluids with electrolytes, rest in cool place', 'moderate'),
(25, 'Heat Exhaustion', 'Heavy sweating, weakness, nausea, dizziness', 'Move to cool place, hydrate with electrolytes, cool compresses', 'moderate'),
(26, 'Hypothermia (Mild)', 'Shivering, cold skin, confusion, slurred speech', 'Move to warm place, remove wet clothing, warm drinks (non-alcoholic), blanket', 'moderate'),
(27, 'Anxiety Attack', 'Rapid heartbeat, sweating, trembling, shortness of breath', 'Deep breathing exercises, focus on calming thoughts, remove from stressful situation', 'moderate'),
(28, 'Fever', 'Elevated body temperature (above 100.4°F/38°C), chills, sweating, headache, muscle aches', 'Rest, drink fluids, take acetaminophen or ibuprofen to reduce fever, cool compresses', 'mild'),
(29, 'Common Cold', 'Runny nose, sore throat, cough, congestion, mild headache, sneezing', 'Rest, fluids, over-the-counter cold medicines, throat lozenges, steam inhalation', 'mild'),
(30, 'Flu (Influenza)', 'High fever, body aches, fatigue, dry cough, headache, chills', 'Rest, fluids, antiviral medications if early, pain relievers for fever/aches', 'moderate'),
(31, 'Food Poisoning', 'Nausea, vomiting, diarrhea, stomach cramps, fever', 'Stay hydrated with clear fluids, BRAT diet (bananas, rice, applesauce, toast), rest', 'moderate'),
(32, 'Minor Burns', 'Red skin, swelling, pain, possible blisters (for second-degree burns)', 'Cool with running water for 10-15 minutes, apply aloe vera or burn ointment, cover loosely', 'mild'),
(33, 'Cuts and Scrapes', 'Bleeding, pain, possible visible wound', 'Clean with soap and water, apply antibiotic ointment, cover with bandage', 'mild'),
(34, 'Sprains', 'Pain, swelling, bruising, difficulty moving joint', 'RICE method (Rest, Ice, Compression, Elevation), pain relievers', 'moderate'),
(35, 'Sunburn', 'Red, painful skin that feels warm to touch, possible blisters in severe cases', 'Cool compresses, aloe vera gel, stay hydrated, pain relievers if needed', 'mild'),
(36, 'Allergic Reactions (Mild)', 'Itchy eyes, sneezing, rash, mild swelling', 'Antihistamines, cool compresses for itching, avoid allergen', 'mild'),
(37, 'Heartburn', 'Burning sensation in chest, sour taste in mouth, discomfort after eating', 'Antacids, avoid spicy/fatty foods, don\'t lie down after eating', 'mild'),
(38, 'Constipation', 'Infrequent bowel movements, hard stools, bloating, discomfort', 'Increase fiber and water intake, mild laxatives if needed, exercise', 'mild'),
(39, 'Diarrhea', 'Loose, watery stools, abdominal cramps, possible dehydration', 'Stay hydrated, BRAT diet, avoid dairy/fatty foods, consider anti-diarrheal if prolonged', 'moderate'),
(40, 'Headache', 'Pain in head, tension around temples or neck', 'Rest in dark room, hydration, pain relievers, cold compress on forehead', 'mild'),
(41, 'Migraine', 'Severe headache often with nausea, sensitivity to light/sound, visual disturbances', 'Rest in dark quiet room, migraine medications, cold compress, hydration', 'moderate'),
(42, 'Earache', 'Pain in ear, possible fluid drainage, hearing difficulty', 'Warm compress, pain relievers, avoid inserting objects in ear', 'moderate'),
(43, 'Sore Throat', 'Pain when swallowing, scratchy throat, possible swollen glands', 'Warm salt water gargle, throat lozenges, stay hydrated, pain relievers', 'mild'),
(44, 'Nosebleed', 'Bleeding from one or both nostrils', 'Sit upright, pinch nose for 10-15 minutes, lean forward slightly', 'mild'),
(45, 'Insect Bites/Stings', 'Redness, swelling, itching, pain at site', 'Remove stinger if present, clean area, apply cold compress, antihistamine for itching', 'mild'),
(46, 'Poison Ivy/Oak', 'Itchy red rash, bumps, possible blisters', 'Wash area immediately, calamine lotion, cool compresses, oral antihistamines', 'mild'),
(47, 'Motion Sickness', 'Nausea, vomiting, dizziness, sweating', 'Focus on horizon, fresh air, over-the-counter motion sickness medications', 'mild'),
(48, 'Toothache', 'Pain in tooth or jaw, sensitivity to hot/cold', 'Rinse with warm salt water, floss to remove trapped food, pain relievers, see dentist', 'moderate'),
(49, 'UTI (Urinary Tract Infection)', 'Burning during urination, frequent urges, cloudy urine', 'Drink plenty of water, cranberry juice, see doctor if symptoms persist', 'moderate'),
(50, 'Asthma Attack (Mild)', 'Wheezing, shortness of breath, chest tightness', 'Use prescribed inhaler, sit upright, slow deep breaths, seek help if severe', 'moderate'),
(51, 'Dehydration', 'Dry mouth, fatigue, dizziness, dark urine', 'Drink fluids with electrolytes, rest in cool place', 'moderate'),
(52, 'Heat Exhaustion', 'Heavy sweating, weakness, nausea, dizziness', 'Move to cool place, hydrate with electrolytes, cool compresses', 'moderate'),
(53, 'Hypothermia (Mild)', 'Shivering, cold skin, confusion, slurred speech', 'Move to warm place, remove wet clothing, warm drinks (non-alcoholic), blanket', 'moderate'),
(55, 'headce', 'fever', 'take PCm', 'mild'),
(56, 'headce', 'fever', 'take PCm', 'mild');

-- --------------------------------------------------------

--
-- Table structure for table `ambulance_bk_tab`
--

CREATE TABLE `ambulance_bk_tab` (
  `id` int(20) NOT NULL,
  `A_name` varchar(100) NOT NULL,
  `Location` varchar(100) NOT NULL,
  `A_phone` varchar(16) NOT NULL,
  `A_email` varchar(50) NOT NULL,
  `Name` varchar(50) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Phone` varchar(50) NOT NULL,
  `Address` varchar(50) NOT NULL,
  `Status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `ambulance_bk_tab`
--

INSERT INTO `ambulance_bk_tab` (`id`, `A_name`, `Location`, `A_phone`, `A_email`, `Name`, `Email`, `Phone`, `Address`, `Status`) VALUES
(1, 'Fetha 2 Multi Ambulance system', 'Orokeonuoha, Abakaliki', '09065789089', 'ftha3@gmail.com', 'Chigozie Miracle', 'miracle@gmail.com', '07038263846', 'Mbukobe', 'Available'),
(2, 'Fetha 2 Multi Ambulance system', 'Orokeonuoha, Abakaliki', '09065789089', 'ftha3@gmail.com', 'Emeka', 'collins@gmail.com', '66666687798', 'Mbukobe', 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `ambulance_tab`
--

CREATE TABLE `ambulance_tab` (
  `id` int(20) NOT NULL,
  `A_name` varchar(100) NOT NULL,
  `Location` varchar(100) NOT NULL,
  `A_phone` varchar(16) NOT NULL,
  `A_email` varchar(50) NOT NULL,
  `Address` varchar(50) NOT NULL,
  `Status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `ambulance_tab`
--

INSERT INTO `ambulance_tab` (`id`, `A_name`, `Location`, `A_phone`, `A_email`, `Address`, `Status`) VALUES
(1, 'Fetha 2 Multi Ambulance system', 'Orokeonuoha, Abakaliki', '09065789089', 'ftha3@gmail.com', 'okk', 'Available'),
(2, 'Unth Ambulance', 'Orokeonuoha, Abakaliki', '081306754653', 'Unths@gmail.com', '', 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `doc_tb`
--

CREATE TABLE `doc_tb` (
  `id` int(20) NOT NULL,
  `image` varchar(100) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Phone` varchar(16) NOT NULL,
  `Gender` varchar(16) NOT NULL,
  `D_email` varchar(50) NOT NULL,
  `Qualification` varchar(16) NOT NULL,
  `DOB` varchar(16) NOT NULL,
  `Specialization` varchar(16) NOT NULL,
  `Address` varchar(16) NOT NULL,
  `Reg` varchar(100) NOT NULL,
  `Clinic` varchar(100) NOT NULL,
  `Password` varchar(100) NOT NULL,
  `D_id` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `doc_tb`
--

INSERT INTO `doc_tb` (`id`, `image`, `Name`, `Phone`, `Gender`, `D_email`, `Qualification`, `DOB`, `Specialization`, `Address`, `Reg`, `Clinic`, `Password`, `D_id`) VALUES
(1, 'doc_2405_1743477062.jpeg', 'Okeye Chigozie', '08130413479', 'Male', 'agom@gmail.com', 'Napmed', '2025-04-01', 'Pediuatrics', 'Mgbabor  by pres', 'Fetha-1987', 'General Hospital Umahia', '4545', '2405'),
(3, 'doc_5807_1754558625.jpg', 'UBEH JOHN MICHAEL', '09130786536', 'Male', 'johnudeh01@gmail.com', 'MBLS', '1992-10-23', 'PEADITRICS', '#50 EZZA ROAD, H', 'STU-1897', 'MENDALIN SPECILIST HOSPITAL', '8080', '5807'),
(4, 'doc_9869_1754558980.jpg', 'UGURU IKECHUKWU RICHRAD', '07045678635', 'Male', 'uguru2020@gmail.com', 'MLS', '1988-07-07', 'CARDIOLOGIST', '6 ELE STREET ABA', 'CTS-675', 'GODSENT HOSPITAL ABAKALIKI', '6060', '9869');

-- --------------------------------------------------------

--
-- Table structure for table `msg_tab`
--

CREATE TABLE `msg_tab` (
  `id` int(20) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Phone` varchar(16) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `D_email` varchar(50) NOT NULL,
  `Address` varchar(100) NOT NULL,
  `Message` varchar(100) NOT NULL,
  `Reply` varchar(100) NOT NULL,
  `Date_sent` varchar(100) NOT NULL,
  `Status` varchar(100) NOT NULL,
  `Date_replied` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `msg_tab`
--

INSERT INTO `msg_tab` (`id`, `Name`, `Phone`, `Email`, `D_email`, `Address`, `Message`, `Reply`, `Date_sent`, `Status`, `Date_replied`) VALUES
(1, 'Okeye Chigozie', '66666687798', 'okeyechigozie4@gmail.com', 'agom@gmail.com', 'Enugu', 'im having a serious headache, how do i treat it', 'jjjj', 'Thu-Mar-2025', 'Replied', '2025-03-13 19:51:07'),
(2, 'collins', '66666687798', 'collinsf@gmail.com', 'agom@gmail.com', 'dsfgtgffg', 'jkfghjkghvfdcghvjkl;kjh', 'noted', 'Thu-Mar-2025', 'Replied', '2025-03-13 19:49:33'),
(3, 'Emeka', '09835353533', 'collins@gmail.com', 'agom@gmail.com', 'hjhjjk', 'jjkjjk', 'noted bbbb', 'Thu-Mar-2025', 'Replied', '2025-03-13 19:55:18'),
(4, 'Chigozie Miracle', '07038263846', 'miracle@gmail.com', 'ekechi@gmail.com', 'presco junction', 'we are having fire outbreak, kindly respond', 'Movethe children outside immediately', 'Thu-Mar-2025', 'Replied', '2025-03-14 03:36:34'),
(5, 'Chigozie Miracle', '07038263846', 'miracle@gmail.com', 'ogada2@gmail.com', 'jos', 'ok will be there soon', '', 'Thu-Mar-2025', 'Pending', ' '),
(6, 'Chigozie Miracle', '07038263846', 'miracle@gmail.com', 'ekechi@gmail.com', '#15 G. hostel road', 'Busy now', '', 'Sat-Mar-2025', 'Pending', ' '),
(7, 'Chigozie Miracle', '07038263846', 'miracle@gmail.com', 'uguru2020@gmail.com', '89 Omege junction', 'My baby is seriously sick with fever and vomitting, kindly come to our rescue. thank you.', '', 'Sun-Mar-2025', 'Pending', ' '),
(8, 'Chigozie Miracle', '07038263846', 'miracle@gmail.com', 'agom@gmail.com', 'uuuuuu', 'kindly respond please', '', 'Sun-Mar-2025', 'Pending', ' '),
(9, 'Emeka', '66666687798', 'collins@gmail.com', 'agom@gmail.com', 'udensi', 'medrftfrtrtgyugytyf', 'Noted', 'Mon-Mar-2025', 'Replied', '2025-08-07 07:55:13'),
(10, 'Emeka', '66666687798', 'collins@gmail.com', 'agom@gmail.com', 'Mile 50', 'I am having asthama', 'jjhjh', 'Wed-Mar-2025', 'Replied', '2025-08-07 07:54:26'),
(11, 'Emeka', '66666687798', 'collins@gmail.com', 'ogada2@gmail.com', 'mgbabor', 'Im having serious headache, help', '', 'Thu-Apr-2025', 'Pending', ' '),
(12, 'Emeka', '66666687798', 'collins@gmail.com', 'agom@gmail.com', 'jnjkmmk', 'jjkjjk', '', 'Thu-Apr-2025', 'Pending', ' '),
(13, 'Okeye Chigozie', '08130413479', 'okeyechigozie4@gmail.com', 'agom@gmail.com', 'presco', 'im having a serious headache, how do i treat it', '', 'Thu-Aug-2025', 'Pending', ' ');

-- --------------------------------------------------------

--
-- Table structure for table `user_table`
--

CREATE TABLE `user_table` (
  `id` int(20) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Phone` varchar(16) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user_table`
--

INSERT INTO `user_table` (`id`, `Name`, `Phone`, `Email`, `Password`) VALUES
(1, 'Okeye Chigozie', '08130413479', 'okeyechigozie4@gmail.com', '5050'),
(2, 'collins', '09835353533', 'collinsf@gmail.com', '5050'),
(3, 'Emeka', '66666687798', 'collins@gmail.com', '5050'),
(4, 'Ekechi Blessing', '98746464646', 'collins@gmail.com', '5050'),
(5, 'Ekechi Blessing', '09038256789', 'collins@gmail.com', '5050'),
(6, 'Ekechi Blessing', '09038256789', 'collins@gmail.com', '5050'),
(7, 'Chigozie Miracle', '07038263846', 'miracle@gmail.com', '6069');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ailment_tab`
--
ALTER TABLE `ailment_tab`
  ADD PRIMARY KEY (`ailment_id`);

--
-- Indexes for table `ambulance_bk_tab`
--
ALTER TABLE `ambulance_bk_tab`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ambulance_tab`
--
ALTER TABLE `ambulance_tab`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doc_tb`
--
ALTER TABLE `doc_tb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `msg_tab`
--
ALTER TABLE `msg_tab`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_table`
--
ALTER TABLE `user_table`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ailment_tab`
--
ALTER TABLE `ailment_tab`
  MODIFY `ailment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `ambulance_bk_tab`
--
ALTER TABLE `ambulance_bk_tab`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ambulance_tab`
--
ALTER TABLE `ambulance_tab`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `doc_tb`
--
ALTER TABLE `doc_tb`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `msg_tab`
--
ALTER TABLE `msg_tab`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `user_table`
--
ALTER TABLE `user_table`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
