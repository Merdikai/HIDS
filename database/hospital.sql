-- phpMyAdmin SQL Dump
-- version 3.5.2.2
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Jan 14, 2021 at 06:23 PM
-- Server version: 5.5.27
-- PHP Version: 5.4.7

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";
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
  `squestion` varchar(100) NOT NULL,
  `sanswer` varchar(100) NOT NULL,
  `status` varchar(50) NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `account`
--

INSERT INTO `account` (`username`, `password`, `role`, `ID`, `org`, `squestion`, `sanswer`, `status`) VALUES
('admin', 'admin123', 'Administrator', 'admin', '', '', '', 'activated'),
('Mbr0001', 'Mbr0001', 'Medical director', 'Mbr0001', 'Bale Robe General hospital', '', '', 'activated'),
('Mgr0001', 'Mgr0001', 'Medical director', 'Mgr0001', 'Goba Referal Hospital', '', '', 'activated');

-- --------------------------------------------------------

--
-- Table structure for table `changeschedule`
--

CREATE TABLE IF NOT EXISTS `changeschedule` (
  `cid` int(11) NOT NULL AUTO_INCREMENT,
  `ID` varchar(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `fromdate` varchar(50) NOT NULL,
  `fromentry` varchar(50) NOT NULL,
  `fromexit` varchar(50) NOT NULL,
  `todate` varchar(50) NOT NULL,
  `toentry` varchar(50) NOT NULL,
  `toexit` varchar(50) NOT NULL,
  `remark` varchar(500) NOT NULL,
  `organization` varchar(50) NOT NULL,
  `sid` int(11) NOT NULL,
  PRIMARY KEY (`cid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `feed`
--

CREATE TABLE IF NOT EXISTS `feed` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `too` varchar(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `msg` varchar(200) NOT NULL,
  `email` varchar(50) NOT NULL,
  `date` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `gobaref`
--

CREATE TABLE IF NOT EXISTS `gobaref` (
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
-- Dumping data for table `gobaref`
--

INSERT INTO `gobaref` (`firstname`, `lastname`, `ID`, `position`, `status`, `specialization`, `nationality`, `organization`) VALUES
('tesfaye', 'Degu', 'Mgr0001', 'Medical director', 'active', 'Ear', 'Ethiopia', 'Goba Referal Hospital');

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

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
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `message`
--

INSERT INTO `message` (`mid`, `sender`, `reciver`, `subj`, `message`, `status`, `datee`) VALUES
(1, 'Bale Robe General hospital', 'administrator', 'MR.medical director', 'dr yonas suspended for 2 years', 'no', '2020-12-25 11:14:27'),
(2, 'tesfaye', 'Bale Robe General hospital', 'md', 'pls approve my message', 'no', '2020-12-25 12:03:12');

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE IF NOT EXISTS `news` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(900) NOT NULL,
  `description` varchar(900) NOT NULL,
  `date` datetime NOT NULL,
  `pic` varchar(500) NOT NULL,
  `fromm` varchar(500) NOT NULL,
  `status` varchar(50) NOT NULL,
  `block` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=34 ;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `title`, `description`, `date`, `pic`, `fromm`, `status`, `block`) VALUES
(9, 'Quality of early family relationship affects  Chlidrens mental health ', 'The birth of a child is often a long-awaited and deeply meaningful event, but the transition to parenthood also forces the parents to revise their interparental romantic relationship. At the same time as the parents learn how to cope with the new situation,the infant undergoes one of the most intense developmental periods in human life. Attachment research has demonstrated the importance of the mother-infant relationship to children’s emotional development, but there is still relatively little research on the role of fathers, the marital relationship and the family as a whole.', '2020-03-07 09:53:14', 'index.jpg', 'Bale Robe General hospital', 'active', 'no'),
(10, 'Virtual reality therapy is effective in significantly reducing pain for hospitalized patients, according to a new Cedars-Sinai study.', 'In the study, published online by JMIR Mental Health, a sister publication of the Journal of Medical Internet Research, investigators examined 100 hospitalized patients who reported pain scores of greater than 3 on the Numeric Pain Rating Scale from zero to 10.\r\n\r\nFifty patients received virtual reality therapy consisting of wearing virtual reality goggles to watch calming video content such as helicopter rides over scenic portions of Iceland, or imagery of swimming in the ocean with whales. Those patients reported a 24 percent drop in pain scores after using the virtual reality goggles.\r\n\r\nAnother 50 patients viewed a standard, two-dimensional nature video, depicting relaxing scenes with a calming music audio track, on a close-proximity screen. Although those patients also experienced a reduction in pain, the decrease of 13.2 percent was less dramatic.', '2017-06-19 15:33:59', 'vther.jpg', 'Bale Robe General hospital', 'active', 'no'),
(11, 'Pregnancy problems not necessarily tied to Zika viral load or Dengue fever', 'Zika viral load and the degree of Zika symptoms during pregnancy were not necessarily associated with problems during pregnancy or fetal abnormalities at birth, researchers have found. They also found that the presence of antibodies to previously acquired dengue fever was not necessarily connected to abnormalities during pregnancy or at birth.', '2017-06-19 15:31:39', 'den.jpg', 'Bale Robe General hospital', 'active', 'no'),
(12, 'Cancer cells send signals boosting survival and drug resistance in other cancer cells', 'Researchers report that cancer cells appear to communicate to other cancer cells, activating an internal mechanism that boosts resistance to common chemotherapies and promotes tumor survival.', '2017-06-19 15:30:19', 'cancerr.jpg', 'Bale Robe General hospital', 'active', 'no'),
(13, 'Pregnant women could get on their bikes and stay healthy with better support', 'More people than ever are commuting to work by bicycle in London. According to data from the 2011 census, the city saw a 144% increase in cycle-commuting over the previous decade. This has big health benefits, for the health of the individual cyclist as well as for public health more broadly, as it helps people move more as part of their everyday activities.', '2017-06-19 15:28:06', 'pre.jpg', 'Bale Robe General hospital', 'active', 'no'),
(14, 'An hour per week at the gym lowers the risk of metabolic syndrome', 'Moderate volumes of aerobic exercise training yield important health benefits. Previous studies showed that only 15 minutes a day of moderate-intensity exercise can lower the risk of premature mortality from cardiovascular disease. Research on the health benefits of exercise is usually based on endurance training, such as running and cycling. Resistance exercise, or weight training was already known to reduce the risk of type 2 diabetes or to improve bone health, but nothing was known about its effects on the development of metabolic syndrome.', '2017-06-19 15:27:03', 'meta.jpg', 'Bale Robe General hospital', 'active', 'no'),
(15, 'Predicting treatment effectiveness for adults with autism', 'A collaboration between the Center for BrainHealth at The University of Texas at Dallas and the George Washington University created a protocol to predict individual treatment effectiveness for adults on the autism spectrum. Using functional magnetic resonance imaging (fMRI), the researchers identified certain brain regions that significantly correlate with an increase in social abilities following a virtual environment based training program. Adults on the autism spectrum who showed greater activity in the social brain network prior to the training improved more in emotion recognition than those who showed less activity.', '2017-06-19 15:25:58', 'aut.jpg', 'Bale Robe General hospital', 'active', 'no'),
(17, 'Worship is good for your health', '"Our findings support the overall hypothesis that increased religiosity -- as determined by attendance at worship services -- is associated with less stress and enhanced longevity," said Bruce, a research associate professor of medicine, health and society at Vanderbilt. He is also a Baptist minister.', '2017-06-19 15:24:26', 'wor.jpg', 'Bale Robe General hospital', 'active', 'no'),
(18, 'New blood test predicts who will benefit from targeted prostate cancer treatments', 'Men with multiple copies of the gene responded much less well than otherwise to the targeted therapies abiraterone and enzalutamide -- now standard treatment for advanced prostate cancer.', '2017-06-19 15:23:05', 'pro.jpg', 'Bale Robe General hospital', 'active', 'no'),
(19, 'Investigation tests drug to activate immune system, help fight cancer', 'The Efficacy and Metabolism of Azonafide Antibody-Drug Conjugates (ADCs) in Microgravity investigation seeks to activate immunogenic cell death within the cancer cells, which should kill the cancer and prevent the disease from reoccurring in the future. The experiment explores a new drug and antibody combination that may increase the effectiveness of the treatment and decrease secondary side effects associated with chemotherapy.', '2017-06-19 15:21:42', 'im.jpg', 'Bale Robe General hospital', 'active', 'no'),
(20, 'Pharmacists know more about penicillin allergy than MDs, study shows', 'The study in Annals of Allergy, Asthma and Immunology, the scientific publication of the American College of Allergy, Asthma and Immunology (ACAAI) examined 276 surveys completed by non-allergist physicians, physician assistants, nurse practitioners and pharmacists at Rochester Regional Health. They found more than 80 percent of the general practitioners surveyed in their system knew a referral to an allergist for testing is appropriate for someone with a reported penicillin allergy. Despite that, the physicians had either never referred their patients to an allergist, or had only done so with one patient a year. In addition, pharmacists surveyed in their system had a better overall understanding of penicillin allergy.', '2017-06-19 15:20:18', 'pen.jpg', 'Bale Robe General hospital', 'active', 'no'),
(21, 'Hard data on food allergies', '"Recent reports suggest that food allergies are on the rise, with more food-allergy related hospitalizations in the U.S. over the last decade. However, many studies have been based on telephone surveys or have focused on a specific food allergen or allergen group," said Li Zhou, MD, PhD, of the Division of General Medicine Primary Care at BWH. "We recognized that the electronic health record system could offer a treasure trove of information about allergies to better understand which populations may be most affected and just how common food allergies and intolerances are in the U.S."', '2017-06-19 15:19:13', 'food.jpg', 'Bale Robe General hospital', 'active', 'no'),
(22, 'Traditional Chinese medicine may benefit some heart disease patients', 'Heart disease is the number one cause of death worldwide, and despite advances in Western medicine for treating and preventing heart disease, unmet needs remain. As a result, traditional Chinese medicine is being increasingly looked at as a supplement to Western medicine, but to date randomized controlled trials are overall of poor quality and flawed.', '2017-06-19 15:17:40', 'china.jpg', 'Goba Referal Hospital', 'active', 'no'),
(23, 'Major study heralds new era in treatment of type 2 diabetes', 'The study by The George Institute for Global Health has major implications for the treatment of type 2 diabetes which affects around 450 million people worldwide.\r\nThe findings published in the New England Journal of Medicine found the drug canagliflozin reduced the overall risk of cardiovascular disease by 14 per cent and reduced the risk of heart failure hospitalisation by 33 per cent. It was also shown to have a significant impact on the progression of renal disease.', '2017-06-19 15:14:38', 'diabets.jpg', 'Goba Referal Hospital', 'active', 'no'),
(24, 'Social support more important to mothers', 'For mothers who feel that they are not in control of certain aspects of life and who are struggling with their relationship to their teenage children, social support may make a great difference. But the same does not seem to apply to fathers in the same situation, a new study published in Family Process shows.', '2017-06-19 15:13:24', 'socila.jpg', 'Goba Referal Hospital', 'active', 'no'),
(25, 'More than a third of heater-cooler devices used in open heart surgery may be contaminated with deadly bacteria', 'Thirty-three of 89 (37 percent) heater-cooler units assessed between July 2015 and December 2016 tested positive for Mycobacterium chimaera (M. chimaera), a bacterium associated with fatal infections in open-heart surgery patients, according to new research presented at the 44th Annual Conference of the Association for Professionals in Infection Control and Epidemiology (APIC).', '2017-06-19 15:12:15', 'heart.jpg', 'Goba Referal Hospital', 'active', 'no'),
(26, 'NSAIDs improve survival for certain colorectal cancer patients', 'The study further suggests that NSAIDs such as aspirin, ibuprofen and naproxen have a particularly advantageous effect when taken after diagnosis by colorectal, or CRC, patients without tumor mutation in the KRAS gene (KRAS wild-type tumors): The study shows that NSAID use by this group is associated with a survival benefit of 40 percent. CRC is the second-leading cause of cancer-related deaths in the United States, and about 70 percent of CRC patients in this study have tumors without mutations in the KRAS gene.', '2017-06-19 15:10:58', 'cancer.jpg', 'Goba Referal Hospital', 'active', 'no'),
(27, 'Male infertility: Urogenital infection as a possible cause', 'The main cause of inflammatory disease in the male genital tract are sexually transmitted pathogens or uropathogens (such as Chlamydia trachomatis or Escherichia coli). Furthermore, the spread of viral infections through the bloodstream needs to be considered. The diagnostic evaluation of urogenital infections in most patients with infertility is hampered by an asymptomatic primary chronic disease course. Non-invasive diagnostic markers are currently not available. Especially collecting data on asymptomatic inflammatory reactions in the epididymis and testes is difficult; the latter can be diagnosed with any degree of certainty only by using testicular biopsy. Asymptomatic inflammatory reactions are found in 25% of men who undergo testicular biopsy for infertility', '2017-06-19 15:04:26', 'infert.jpg', 'Goba Referal Hospital', 'active', 'no'),
(28, 'Burden of physical health conditions linked to increased risk of suicide', 'Suicide continues to be a major driver of mortality in the United States. Each year, more than 45,000 people die by suicide and in the past 15 years, the suicide mortality rate has risen by an alarming 24%. A new study in the American Journal of Preventive Medicine examines how illness plays a role in suicide risk. Researchers found that 17 physical health conditions, ailments such as back pain, diabetes, and heart disease, were associated with an increased risk of suicide. Two of the conditions -- sleep disorders and HIV/AIDS -- represented a greater than twofold increase, while traumatic brain injury made individuals nine times more likely to die by suicide.', '2017-06-19 15:00:20', 'suci.jpg', 'Goba Referal Hospital', 'active', 'no'),
(29, 'sadasdas', 'sadasdasdsad', '2017-06-19 12:53:13', '1.PNG', 'Administrator', 'active', 'no'),
(30, 'bkghghjgj', 'hgfhgfghfghfhg', '2017-06-19 22:03:44', 'cancer.jpg', 'Bale Robe General hospital', 'active', 'yes'),
(31, 'admin', 'admin\r\n', '2017-06-19 22:06:56', 'cancerr.jpg', 'Administrator', 'active', 'no'),
(32, 'some', 'corona', '2020-08-18 01:50:20', '4.jpg', 'Administrator', 'active', 'no'),
(33, 'corona info', 'self sjshdkjbjk', '2020-09-06 06:08:19', '4.jpg', 'Administrator', 'active', 'no');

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
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=499 ;

--
-- Dumping data for table `notification`
--

INSERT INTO `notification` (`nid`, `too`, `message`, `status`, `datee`) VALUES
(491, 'Bale Robe General hospital', 'Hello M.D, as your request to create account for   Medical director yonas  is successfully created. Default username and password is  Mbr0001', 'yes', '2020-12-11 17:51:02'),
(492, 'Goba Referal Hospital', 'Hello M.D, as your request to create account for   Medical director tesfaye  is successfully created. Default username and password is  Mgr0001', 'no', '2020-12-11 17:54:35'),
(493, 'Bale Robe General hospital', 'Hello M.D, as your request to create account for   Doctor tesfaye  is successfully created. Default username and password is  br0001', 'yes', '2020-12-25 11:18:24'),
(494, 'br0001', 'Hello Dr.  tesfaye , You will have schedule on  2020/12/28  from  10:50:Am  up to  12:55:Pm', 'yes', '2020-12-25 11:38:38'),
(495, 'Bale Robe General hospital', 'Hello  yonas , Dr.  tesfaye  request to set schedule on  2020/12/29 12:50:Am - 11:55:Pm . Check it on pending schedule.', 'yes', '2020-12-25 11:55:35'),
(496, 'Bale Robe General hospital', 'Hello  tesfaye , Dr.  tesfaye  requested to change his/her schedule from  2020/12/28 10:50:Am - 12:55:Pm  to  2020/12/30 2:10:Am - 6:30:Pm', 'yes', '2020-12-25 11:58:27'),
(497, 'br0001', 'Hello Dr. .tesfaye., Your schedule request for .2020/12/29 .12:50:Am .11:55:Pm .is approved by the Medical Director.', 'no', '2020-12-25 12:19:25'),
(498, 'br0001', 'Hello Dr.  tesfaye , Your request to change schedule from  2020/12/28 10:50:Am - 12:55:Pm  to  2020/12/30 2:10:Am - 6:30:Pm is rejected by the Medical Director.', 'no', '2020-12-25 12:23:16');

-- --------------------------------------------------------

--
-- Table structure for table `pending`
--

CREATE TABLE IF NOT EXISTS `pending` (
  `ID` varchar(50) NOT NULL,
  `Lastname` varchar(50) NOT NULL,
  `Firstname` varchar(50) NOT NULL,
  `organization` varchar(50) NOT NULL,
  `position` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `questionn` varchar(100) NOT NULL,
  `answerr` varchar(100) NOT NULL,
  `pending` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `report`
--

CREATE TABLE IF NOT EXISTS `report` (
  `rid` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(50) NOT NULL,
  `sender` varchar(50) NOT NULL,
  `description` varchar(500) NOT NULL,
  `Date` datetime NOT NULL,
  PRIMARY KEY (`rid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `robe`
--

CREATE TABLE IF NOT EXISTS `robe` (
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
-- Dumping data for table `robe`
--

INSERT INTO `robe` (`ID`, `firstname`, `lastname`, `position`, `status`, `specialization`, `nationality`, `organization`) VALUES
('br0001', 'tesfaye', 'degu', 'Doctor', 'active', 'eye', 'Ethiopia', 'Bale Robe General hospital'),
('Mbr0001', 'yonas', 'aleme', 'Medical director', 'active', 'bone', 'Angola', 'Bale Robe General hospital');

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
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `schedule`
--

INSERT INTO `schedule` (`ID`, `docname`, `entry`, `exitt`, `date`, `specialization`, `nationality`, `organization`, `status`, `block`, `sid`) VALUES
('br0001', 'tesfaye', '10:50:Am', '12:55:Pm', '2020/12/28', 'eye', 'Ethiopia', 'Bale Robe General hospital', 'active', 'no', 1);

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
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=56 ;

--
-- Dumping data for table `service`
--

INSERT INTO `service` (`id`, `typee`, `price`, `hospital`, `status`, `block`) VALUES
(8, 'Cholestrol', '20', 'Bale Robe General hospital', 'active', 'no'),
(9, 'Blood Film', '10', 'Bale Robe General hospital', 'active', 'no'),
(10, 'Blood Group', '20', 'Bale Robe General hospital', 'active', 'no'),
(11, 'Pregnancy Test', '30', 'Bale Robe General hospital', 'active', 'no'),
(12, 'UREA', '20', 'Bale Robe General hospital', 'active', 'no'),
(13, 'Urine Microscopy', '8', 'Bale Robe General hospital', 'active', 'no'),
(14, 'Urine Chemical Test', '15', 'Bale Robe General hospital', 'active', 'no'),
(15, 'Stool Examination', '11', 'Bale Robe General hospital', 'active', 'no'),
(16, 'Wet smear', '13', 'Bale Robe General hospital', 'active', 'no'),
(17, 'Loop/IUCD removal', '30', 'Bale Robe General hospital', 'active', 'no'),
(18, 'Colpotomy', '100', 'Bale Robe General hospital', 'active', 'no'),
(19, 'Lid repair', '30', 'Bale Robe General hospital', 'active', 'no'),
(20, 'Tarsatomy', '40', 'Bale Robe General hospital', 'active', 'no'),
(21, 'Biopsy', '40', 'Bale Robe General hospital', 'active', 'no'),
(22, 'Cauterization', '100', 'Bale Robe General hospital', 'active', 'no'),
(23, 'Colperrhaphy', '150', 'Bale Robe General hospital', 'active', 'no'),
(24, 'Laparatomy& CS', '200', 'Bale Robe General hospital', 'active', 'no'),
(25, 'Tracostom', '150', 'Bale Robe General hospital', 'active', 'no'),
(26, 'Mastectomy', '200', 'Bale Robe General hospital', 'active', 'no'),
(27, 'Blood Film ', '10', 'Goba Referal Hospital', 'active', 'no'),
(28, 'Blodd Group', '30', 'Goba Referal Hospital', 'active', 'no'),
(29, 'RBC morphology ', '35', 'Goba Referal Hospital', 'active', 'no'),
(30, 'ALP ', '20', 'Goba Referal Hospital', 'active', 'no'),
(31, 'Widal and weiflex ', '40', 'Goba Referal Hospital', 'active', 'no'),
(32, 'Romatiod factor', '22', 'Goba Referal Hospital', 'active', 'no'),
(33, 'Widal ', '20', 'Goba Referal Hospital', 'active', 'no'),
(34, 'BILT', '20', 'Goba Referal Hospital', 'active', 'no'),
(35, 'Corenal Tear ', '80', 'Goba Referal Hospital', 'active', 'no'),
(36, 'Mastectomy', '200', 'Goba Referal Hospital', 'active', 'no'),
(37, 'Probing ', '25', 'Goba Referal Hospital', 'active', 'no'),
(38, 'Biopsy', '40', 'Debre Berhan referal hospital', 'active', 'no'),
(39, 'Short leg cast/adult', '50', 'Debre Berhan referal hospital', 'active', 'no'),
(40, 'Long leg cast/adult ', '50', 'Debre Berhan referal hospital', 'active', 'no'),
(41, 'Root canal filling', '200', 'Debre Berhan referal hospital', 'active', 'no'),
(42, 'Abscess tooth drainage', '75', 'Debre Berhan referal hospital', 'active', 'no'),
(43, 'Excision of periodinitits', '50', 'Debre Berhan referal hospital', 'active', 'no'),
(44, 'Alveolar bone fracture/splitting', '100', 'Debre Berhan referal hospital', 'active', 'no'),
(45, 'Root canal filling', '200', 'Debre Berhan referal hospital', 'active', 'no'),
(46, 'Eviscreation', '50', 'Debre Berhan referal hospital', 'active', 'no'),
(48, 'CD4', '0', 'Ayu hospital', 'active', 'no'),
(49, 'Blood Donation', '0', 'Ayu hospital', 'active', 'no'),
(50, 'Sputum', '0', 'Ayu hospital', 'active', 'no'),
(51, 'Sputum', '0', 'Debre Berhan referal hospital', 'active', 'no'),
(52, 'Blood Donation', '0', 'Debre Berhan referal hospital', 'active', 'no'),
(53, 'Viral load', '0', 'Debre Berhan referal hospital', 'active', 'no'),
(54, 'CD4', '0', 'Debre Berhan referal hospital', 'active', 'no'),
(55, 'hiv', '20', 'Ayu hospital', 'active', 'no');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
