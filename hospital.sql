-- phpMyAdmin SQL Dump
-- version 4.0.9
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: May 11, 2017 at 12:37 PM
-- Server version: 5.6.14
-- PHP Version: 5.5.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `hospital`
--

-- --------------------------------------------------------

--
-- Table structure for table `account`
--

CREATE TABLE IF NOT EXISTS `account` (
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `role` varchar(50) NOT NULL,
  `ID` varchar(50) NOT NULL,
  `org` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `account`
--

INSERT INTO `account` (`username`, `password`, `role`, `ID`, `org`, `status`) VALUES
('admin', 'admin', 'Administrator', 'admin', '', 'activated'),
('abdu', '123', 'Doctor', 'ayu001', 'Ayu hospital', 'activated'),
('abro', '12345', 'Doctor', 'ayu002', 'Ayu hospital', 'activated'),
('tile', '12345', 'Medical director', 'ayu003', 'Ayu hospital', 'activated'),
('sultae', 'hazard', 'Doctor', 'ayu600', 'Ayu hospital', 'activated'),
('habte', '1234', 'Medical director', 'dbr002', 'Debre Berhan referal hospital', 'activated'),
('abeba', '1212', 'Doctor', 'dbr003', 'Debre Berhan referal hospital', 'activated');

-- --------------------------------------------------------

--
-- Table structure for table `ayu`
--

CREATE TABLE IF NOT EXISTS `ayu` (
  `ID` varchar(50) NOT NULL,
  `firstname` varchar(50) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `position` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL,
  `specialization` varchar(50) NOT NULL,
  `nationality` varchar(50) NOT NULL,
  `organization` varchar(50) NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ayu`
--

INSERT INTO `ayu` (`ID`, `firstname`, `lastname`, `position`, `status`, `specialization`, `nationality`, `organization`) VALUES
('ayu001', 'abdu', 'yenus', 'Doctor', 'active', 'Eye', 'Ethiopia', 'Ayu hospital'),
('ayu002', 'abraham', 'kassaw', 'Doctor', 'active', 'Bone', 'Ethiopia', 'Ayu hospital'),
('ayu003', 'tilahun', 'tesfahun', 'Medical director', 'active', 'none', 'Ethiopian', 'Ayu hospital'),
('ayu004', 'abebe', 'kebede', 'Doctor', 'active', 'Surgery', 'Ethiopia', 'Ayu hospital'),
('ayu600', 'sultan', 'hussen', 'Doctor', 'active', 'surgery', 'France', 'Ayu hospital');

-- --------------------------------------------------------

--
-- Table structure for table `changeschedule`
--

CREATE TABLE IF NOT EXISTS `changeschedule` (
  `cid` int(11) NOT NULL AUTO_INCREMENT,
  `ID` varchar(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `fromm` varchar(50) NOT NULL,
  `too` varchar(50) NOT NULL,
  `remark` varchar(500) NOT NULL,
  `organization` varchar(50) NOT NULL,
  `sid` int(11) NOT NULL,
  PRIMARY KEY (`cid`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Dumping data for table `changeschedule`
--

INSERT INTO `changeschedule` (`cid`, `ID`, `name`, `fromm`, `too`, `remark`, `organization`, `sid`) VALUES
(1, 'ayu001', 'abdu', '2020/05/30 1:10:Am - 4:00:Am', '2017/05/30 4:20:Am - 6:10:Pm', 'asdsadsadasda', 'Ayu hospital', 108),
(2, 'ayu001', 'abdu', '2017/05/10 1:20:Am - 4:35:Pm', '2017/05/31 1:05:Pm - 7:30:Pm', 'dhkjhkjfhsjgkhd', 'Ayu hospital', 111),
(3, 'ayu001', 'abdu', '2017/05/10 1:20:Am - 4:35:Pm', '2021/05/08 1:05:Pm - 8:30:Am', 'kjdflsjdfjk', 'Ayu hospital', 111),
(4, 'ayu001', 'abdu', '2017/05/10 1:20:Am - 4:35:Pm', '2023/05/31 4:05:Am - 9:40:Am', 'ekwflwejfwejkfw', 'Ayu hospital', 111);

-- --------------------------------------------------------

--
-- Table structure for table `dbreferal`
--

CREATE TABLE IF NOT EXISTS `dbreferal` (
  `firstname` varchar(50) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `ID` varchar(50) NOT NULL,
  `position` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL,
  `specialization` varchar(50) NOT NULL,
  `nationality` varchar(50) NOT NULL,
  `organization` varchar(50) NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `dbreferal`
--

INSERT INTO `dbreferal` (`firstname`, `lastname`, `ID`, `position`, `status`, `specialization`, `nationality`, `organization`) VALUES
('mesret', 'zenebe', 'dbr001', 'Doctor', 'active', 'Surgery', 'Ethiopia', 'Debre Berhan referal hospital'),
('habtamu', 'yeshiwas', 'dbr002', 'Medical director', 'active', 'none', 'Ethiopia', 'Debre Berhan referal hospital'),
('abebanesh', 'yihunae', 'dbr003', 'Doctor', 'active', 'Teeth', 'Ethiopia', 'Debre Berhan referal hospital'),
('abc', 'def', 'dbr005', 'Doctor', 'active', 'Eye', 'Ethiopia', 'Debre Berhan referal hospital'),
('abebe', 'kebede ', 'dbr200', 'Doctor', 'active', 'bone', 'Ethiopia', 'Debre Berhan referal hospital');

-- --------------------------------------------------------

--
-- Table structure for table `feed`
--

CREATE TABLE IF NOT EXISTS `feed` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `msg` varchar(200) NOT NULL,
  `email` varchar(50) NOT NULL,
  `date` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `information`
--

CREATE TABLE IF NOT EXISTS `information` (
  `iid` int(50) NOT NULL AUTO_INCREMENT,
  `sender` varchar(50) NOT NULL,
  `title` varchar(50) NOT NULL,
  `description` varchar(500) NOT NULL,
  `organization` varchar(50) NOT NULL,
  `typee` varchar(50) NOT NULL,
  PRIMARY KEY (`iid`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `information`
--

INSERT INTO `information` (`iid`, `sender`, `title`, `description`, `organization`, `typee`) VALUES
(1, 'ayu003', 'gfgfdgdf', 'dfgfgfgdfgdfgfg', 'Ayu hospital', 'service');

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

CREATE TABLE IF NOT EXISTS `message` (
  `mid` int(11) NOT NULL AUTO_INCREMENT,
  `sender` varchar(500) NOT NULL,
  `reciver` varchar(500) NOT NULL,
  `subj` varchar(50) NOT NULL,
  `message` varchar(500) NOT NULL,
  `status` varchar(50) NOT NULL,
  `datee` datetime NOT NULL,
  PRIMARY KEY (`mid`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=98 ;

--
-- Dumping data for table `message`
--

INSERT INTO `message` (`mid`, `sender`, `reciver`, `subj`, `message`, `status`, `datee`) VALUES
(89, 'administrator', 'Ayu hospital', 'jjkhfjkdhfkjdshk', 'jfkjdfhjkdshkjhfkjsf', 'yes', '2017-05-06 19:46:47'),
(90, 'Ayu hospital', 'administrator', 'afer', 'afer bla', 'yes', '2017-05-06 19:47:44'),
(92, 'Ayu hospital', 'administrator', 'kdlslfkdjfdlks', 'kdlkvlxcnvlcvnckvds\r\ng\r\nf\r\ng\r\nfgf\r\ng\r\nfg\r\ndf', 'yes', '2017-05-06 19:50:18'),
(93, 'abdu', 'Ayu hospital', 'hello ', 'asdf', 'yes', '2017-05-07 07:21:49'),
(94, 'abebanesh', 'Debre Berhan referal hospital', 'hello', 'jkfkjdhkfkdhfkjhsd\r\n', 'yes', '2017-05-07 12:16:28'),
(95, 'Ayu hospital', 'sultan', 'tyty', 'trytryr', 'yes', '2017-05-07 12:32:10'),
(96, 'Ayu hospital', 'abdu', 'fhhgfh', 'hello abdu', 'yes', '2017-05-07 12:38:48'),
(97, 'sultan', 'Ayu hospital', 'hello ', 'hello md', 'yes', '2017-05-07 12:41:41');

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE IF NOT EXISTS `news` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(500) NOT NULL,
  `description` varchar(500) NOT NULL,
  `date` datetime NOT NULL,
  `pic` varchar(500) NOT NULL,
  `fromm` varchar(500) NOT NULL,
  `status` varchar(50) NOT NULL,
  `block` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `title`, `description`, `date`, `pic`, `fromm`, `status`, `block`) VALUES
(1, 'heart ', '0n june 30, 2017 there will be free service. ', '2017-05-10 08:42:18', '7.jpg', 'Ayu hospital', 'active', 'yes');

-- --------------------------------------------------------

--
-- Table structure for table `notification`
--

CREATE TABLE IF NOT EXISTS `notification` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `too` varchar(50) NOT NULL,
  `message` varchar(500) NOT NULL,
  `status` varchar(50) NOT NULL,
  `datee` datetime NOT NULL,
  PRIMARY KEY (`nid`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=333 ;

--
-- Dumping data for table `notification`
--

INSERT INTO `notification` (`nid`, `too`, `message`, `status`, `datee`) VALUES
(299, 'admin', 'Hello Admin,   Doctor mesret , wants to create account. Check it on pending schedule.', 'yes', '2017-05-06 18:54:50'),
(300, 'ayu003', 'Hello  tilahun , Dr.  abdu  request to set schedule on  2017/05/31 1:00:Am - 12:00:Am . Check it on pending schedule.', 'yes', '2017-05-06 19:04:40'),
(301, 'ayu003', 'Hello  tilahun , Dr.  abdu  requested to change his/her schedule from  2017/05/31 4:20:Pm - 11:30:Pm  to  2018/05/10 1:00:Am - 10:40:Pm', 'yes', '2017-05-06 19:15:37'),
(303, 'ayu001', 'Hello Dr. .abdu., Your schedule request for .2017/05/31 .1:00:Am .12:00:Am .is approved by the Medical Director.', 'yes', '2017-05-06 19:29:26'),
(304, 'ayu001', 'Hello Dr. .abdu., Your request to change schedule from . 2017/05/31 4:20:Pm - 11:30:Pm . to  .2018/05/10 1:00:Am - 10:40:Pm .is approved by the Medical Director.', 'yes', '2017-05-06 19:29:45'),
(305, 'ayu001', 'Hello Dr. .abdu., Your schedule on .2022/05/04 .1:05:Am .7:05:Am .is removed by the Medical Director.', 'yes', '2017-05-06 19:30:00'),
(306, 'ayu001', 'Hello Dr.  abdu , Your schedule on   :: - ::  is changed to 2017/05/31 11:40:Am - 8:45:Am', 'yes', '2017-05-06 19:30:40'),
(310, 'ayu001', 'Hello Dr.  abdu , You will have schedule on  2017/05/10  from  1:20:Am  up to  4:35:Pm', 'yes', '2017-05-08 16:57:18'),
(311, 'ayu003', 'Hello  tilahun , Dr.  abdu  requested to change his/her schedule from  2020/05/30 1:10:Am - 4:00:Am  to  2017/05/30 4:20:Am - 6:10:Pm', 'no', '2017-05-08 16:59:04'),
(312, 'ayu003', 'Hello  tilahun , Dr.  abdu  request to set schedule on  2017/05/24 8:20:Am - 7:45:Am . Check it on pending schedule.', 'no', '2017-05-08 16:59:23'),
(313, 'ayu004', 'Hello Dr.  abebe , You will have schedule on  2017/05/31  from  1:05:Pm  up to  7:15:Pm', 'no', '2017-05-08 17:01:44'),
(314, 'ayu001', 'Hello Dr. .abdu., Your schedule on .2017/05/15 .2:40:Am .5:50:Am .is removed by the Medical Director.', 'yes', '2017-05-08 17:16:26'),
(315, 'ayu002', 'Hello Dr. .abraham., Your schedule on .2017/05/30 .5:10:Pm .7:10:Pm .is removed by the Medical Director.', 'no', '2017-05-08 17:16:28'),
(316, 'ayu001', 'Hello Dr. .abdu., Your schedule on .2017/05/31 .11:40:Am .8:45:Am .is removed by the Medical Director.', 'yes', '2017-05-08 17:16:30'),
(317, 'ayu001', 'Hello Dr. .abdu., Your schedule on .2018/05/30 .1:10:Am .5:20:Pm .is removed by the Medical Director.', 'yes', '2017-05-08 17:16:32'),
(318, 'ayu001', 'Hello Dr. .abdu., Your schedule on .2020/05/30 .1:10:Am .4:00:Am .is removed by the Medical Director.', 'yes', '2017-05-08 17:16:34'),
(319, 'ayu003', 'Hello  tilahun , Dr.  abdu  request to set schedule on  2017/05/30 7:40:Am - 5:35:Am . Check it on pending schedule.', 'no', '2017-05-08 21:37:07'),
(320, 'ayu003', 'Hello  tilahun , Dr.  abdu  requested to change his/her schedule from  2017/05/10 1:20:Am - 4:35:Pm  to  2017/05/31 1:05:Pm - 7:30:Pm', 'no', '2017-05-08 21:37:58'),
(322, 'ayu003', 'Hello  tilahun , Dr.  abdu  requested to change his/her schedule from  2017/05/10 1:20:Am - 4:35:Pm  to  2021/05/08 1:05:Pm - 8:30:Am', 'no', '2017-05-08 21:41:29'),
(324, 'Ayu hospital', 'Hello  tilahun , Dr.  abdu  request to set schedule on  2017/05/31 10:40:Am - 7:35:Am . Check it on pending schedule.', 'yes', '2017-05-08 21:45:55'),
(325, 'ayu001', 'Hello Dr.  abdu , You will have schedule on  2021/05/28  from  6:20:Am  up to  7:25:Am', 'yes', '2017-05-08 21:50:03'),
(326, 'ayu001', 'Hello Dr. .abdu., Your schedule on .2017/05/10 .1:20:Am .4:35:Pm .is removed by the Medical Director.', 'yes', '2017-05-09 07:08:59'),
(327, 'ayu001', 'Hello Dr. .abdu., Your schedule on .2021/05/28 .6:20:Am .7:25:Am .is removed by the Medical Director.', 'yes', '2017-05-09 07:28:54'),
(328, 'ayu001', 'Hello Dr.  abdu , You will have schedule on  2017/05/31  from  4:15:Am  up to  9:30:Am', 'yes', '2017-05-09 07:30:36'),
(329, 'dbr001', 'Hello Dr.  mesret , You will have schedule on  2024/05/28  from  3:05:Am  up to  5:30:Pm', 'no', '2017-05-09 07:32:00'),
(330, 'dbr003', 'Hello Dr.  abebanesh , You will have schedule on  2021/05/28  from  5:25:Am  up to  9:50:Am', 'yes', '2017-05-09 07:33:42'),
(331, 'Debre Berhan referal hospital', 'Hello  habtamu , Dr.  abebanesh  request to set schedule on  2025/05/28 8:35:Am - 7:40:Am . Check it on pending schedule.', 'yes', '2017-05-09 07:34:48'),
(332, 'Ayu hospital', 'Hello  tilahun , Dr.  abdu  request to set schedule on  2017/05/10 2:40:Am - 7:40:Am . Check it on pending schedule.', 'yes', '2017-05-10 13:26:33');

-- --------------------------------------------------------

--
-- Table structure for table `pending`
--

CREATE TABLE IF NOT EXISTS `pending` (
  `ID` varchar(50) NOT NULL,
  `Lastname` varchar(50) NOT NULL,
  `Firstname` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `organization` varchar(50) NOT NULL,
  `position` varchar(50) NOT NULL,
  `pending` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pending`
--

INSERT INTO `pending` (`ID`, `Lastname`, `Firstname`, `username`, `password`, `organization`, `position`, `pending`) VALUES
('dbr001', 'zenebe', 'mesret', 'mesi', '121212', 'Debre Berhan referal hospital', 'Doctor', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `pendingschedule`
--

CREATE TABLE IF NOT EXISTS `pendingschedule` (
  `ID` varchar(50) NOT NULL,
  `docname` varchar(50) NOT NULL,
  `entry` varchar(50) NOT NULL,
  `exitt` varchar(50) NOT NULL,
  `date` varchar(50) NOT NULL,
  `specialization` varchar(50) NOT NULL,
  `nationality` varchar(50) NOT NULL,
  `organization` varchar(50) NOT NULL,
  `sid` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`sid`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=101 ;

--
-- Dumping data for table `pendingschedule`
--

INSERT INTO `pendingschedule` (`ID`, `docname`, `entry`, `exitt`, `date`, `specialization`, `nationality`, `organization`, `sid`) VALUES
('dbr003', 'abebanesh', '9:25:Am', '10:35:Pm', '2017/05/03', 'Teeth', 'Ethiopia', 'Debre Berhan referal hospital', 94),
('ayu001', 'abdu', '8:20:Am', '7:45:Am', '2017/05/24', 'Eye', 'Ethiopia', 'Ayu hospital', 95),
('ayu001', 'abdu', '7:40:Am', '5:35:Am', '2017/05/30', 'Eye', 'Ethiopia', 'Ayu hospital', 96),
('ayu001', 'abdu', '10:40:Am', '9:40:Am', '2022/05/27', 'Eye', 'Ethiopia', 'Ayu hospital', 97),
('ayu001', 'abdu', '10:40:Am', '7:35:Am', '2017/05/31', 'Eye', 'Ethiopia', 'Ayu hospital', 98),
('dbr003', 'abebanesh', '8:35:Am', '7:40:Am', '2025/05/28', 'Teeth', 'Ethiopia', 'Debre Berhan referal hospital', 99),
('ayu001', 'abdu', '2:40:Am', '7:40:Am', '2017/05/10', 'Eye', 'Ethiopia', 'Ayu hospital', 100);

-- --------------------------------------------------------

--
-- Table structure for table `report`
--

CREATE TABLE IF NOT EXISTS `report` (
  `rid` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(50) NOT NULL,
  `sender` varchar(50) NOT NULL,
  `description` varchar(500) NOT NULL,
  `Date` date NOT NULL,
  `organization` varchar(50) NOT NULL,
  PRIMARY KEY (`rid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `schedule`
--

CREATE TABLE IF NOT EXISTS `schedule` (
  `ID` varchar(50) NOT NULL,
  `docname` varchar(50) NOT NULL,
  `entry` varchar(50) NOT NULL,
  `exitt` varchar(50) NOT NULL,
  `date` varchar(50) NOT NULL,
  `specialization` varchar(50) NOT NULL,
  `nationality` varchar(50) NOT NULL,
  `organization` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL,
  `block` varchar(50) NOT NULL,
  `sid` int(50) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`sid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `service`
--

CREATE TABLE IF NOT EXISTS `service` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `typee` varchar(500) NOT NULL,
  `price` varchar(500) NOT NULL,
  `hospital` varchar(500) NOT NULL,
  `status` varchar(50) NOT NULL,
  `block` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Dumping data for table `service`
--

INSERT INTO `service` (`id`, `typee`, `price`, `hospital`, `status`, `block`) VALUES
(1, 'sss', '123', 'Ayu hospital', 'active', 'no'),
(2, 'qweq', '23', 'Debre Berhan referal hospital', 'active', 'no'),
(3, 'trd', '33', 'Debre Berhan referal hospital', 'active', 'no'),
(4, 'hhg', '545', 'Debre Berhan referal hospital', 'active', 'no');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
