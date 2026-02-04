-- phpMyAdmin SQL Dump
-- version 4.1.12
-- http://www.phpmyadmin.net
--
-- Servidor: localhost:3306
-- Tiempo de generación: 13-07-2014 a las 22:50:25
-- Versión del servidor: 5.1.73
-- Versión de PHP: 5.4.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Base de datos: `moonmetrics`
--
CREATE DATABASE IF NOT EXISTS `moonmetrics` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `moonmetrics`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `Channel`
--

DROP TABLE IF EXISTS `Channel`;
CREATE TABLE IF NOT EXISTS `Channel` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `platform_id` int(11) DEFAULT NULL,
  `uploader_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `modified_at` datetime NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `canonical_title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `description` varchar(1024) COLLATE utf8_unicode_ci DEFAULT NULL,
  `thumbnail` longtext COLLATE utf8_unicode_ci,
  `platform_channel_id` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `published_at` datetime NOT NULL,
  `last_scrapped` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_6D44B7DB31B4FBB0` (`canonical_title`),
  UNIQUE KEY `UNIQ_6D44B7DBA015409` (`platform_channel_id`),
  KEY `IDX_6D44B7DBFFE6496F` (`platform_id`),
  KEY `IDX_6D44B7DB16678C77` (`uploader_id`)
) ENGINE=MYISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=4 ;

--
-- Volcado de datos para la tabla `Channel`
--

INSERT INTO `Channel` (`id`, `platform_id`, `uploader_id`, `created_at`, `modified_at`, `title`, `canonical_title`, `description`, `thumbnail`, `platform_channel_id`, `published_at`, `last_scrapped`) VALUES
(1, NULL, NULL, '2014-07-09 17:53:10', '2014-07-10 12:26:54', 'Relaxing Music', 'relaxing music', 'Nature Sounds, Relaxing Music Channel with Music for Relaxation, Study, Sleep, Meditation, Relax, Yoga, Reiki, ASMR, Sound Therapy, rain sound, ocean waves sound.', 'https://yt3.ggpht.com/-dSJu0husQ3M/AAAAAAAAAAI/AAAAAAAAAAA/YLkJeekBTOk/s88-c-k-no/photo.jpg', 'UCR9EuMWhNOQ5xbMRnAxl5Vg', '2006-08-17 04:00:40', '2014-07-10 12:26:54'),
(2, NULL, NULL, '2014-07-10 04:17:54', '2014-07-10 04:17:55', 'acceseo', 'acceseo', 'Diseño web, programación web, community manager, posicionamiento web SEO. Asesoramiento para empresa y emprendedores. Formación en productividad. (Alcoy, Alicante)', 'https://yt3.ggpht.com/-NSTOw4S01nM/AAAAAAAAAAI/AAAAAAAAAAA/XsgSTFdlAr0/s88-c-k-no/photo.jpg', 'UCiXpuQmHlDTIrsk9Jg8RX7Q', '2009-10-03 06:48:49', '2014-07-10 04:17:55'),
(3, NULL, NULL, '2014-07-11 06:39:28', '2014-07-11 06:40:04', 'PewDiePie', 'pewdiepie', 'Businessy stuff: business dot pewdiepie at gmail dot com', 'https://yt3.ggpht.com/-rJq9gk1QIis/AAAAAAAAAAI/AAAAAAAAAAA/Kx4wkvKOfxY/s88-c-k-no/photo.jpg', 'UC-lHJZR3Gqxm24_Vd_AJ5Yw', '2010-04-29 06:54:00', '2014-07-11 06:40:04');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ChannelStatistics`
--

DROP TABLE IF EXISTS `ChannelStatistics`;
CREATE TABLE IF NOT EXISTS `ChannelStatistics` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `channel_id` int(11) DEFAULT NULL,
  `timestamp` datetime NOT NULL,
  `comment_count` bigint(20) NOT NULL,
  `hidden_subscriber_count` bigint(20) NOT NULL,
  `subscriber_count` bigint(20) NOT NULL,
  `video_count` int(11) NOT NULL,
  `view_count` bigint(20) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_61CCB02A72F5A1AA` (`channel_id`)
) ENGINE=MYISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=7 ;

--
-- Volcado de datos para la tabla `ChannelStatistics`
--

INSERT INTO `ChannelStatistics` (`id`, `channel_id`, `timestamp`, `comment_count`, `hidden_subscriber_count`, `subscriber_count`, `video_count`, `view_count`) VALUES
(1, 1, '2014-07-09 17:53:10', 8, 0, 13271, 116, 3633356),
(2, 1, '2014-07-09 17:53:16', 8, 0, 13271, 116, 3633356),
(3, 2, '2014-07-10 04:17:55', 0, 0, 18, 9, 530),
(4, 1, '2014-07-10 12:26:54', 8, 0, 13325, 117, 3648234),
(5, 3, '2014-07-11 06:39:29', 289321, 0, 28424101, 1849, 5081290136),
(6, 3, '2014-07-11 06:40:04', 289321, 0, 28424112, 1849, 5081290136);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `DataRequest`
--

DROP TABLE IF EXISTS `DataRequest`;
CREATE TABLE IF NOT EXISTS `DataRequest` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `timestamp` datetime NOT NULL,
  `ip` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_EB7BEF4EA76ED395` (`user_id`)
) ENGINE=MYISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `featuredChannels`
--

DROP TABLE IF EXISTS `featuredChannels`;
CREATE TABLE IF NOT EXISTS `featuredChannels` (
  `channel_id` int(11) NOT NULL,
  `featured_channel_id` int(11) NOT NULL,
  PRIMARY KEY (`channel_id`,`featured_channel_id`),
  KEY `IDX_DFEB71D072F5A1AA` (`channel_id`),
  KEY `IDX_DFEB71D0AC165FEF` (`featured_channel_id`)
) ENGINE=MYISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `fos_user`
--

DROP TABLE IF EXISTS `fos_user`;
CREATE TABLE IF NOT EXISTS `fos_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `username_canonical` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `email_canonical` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `enabled` tinyint(1) NOT NULL,
  `salt` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `last_login` datetime DEFAULT NULL,
  `locked` tinyint(1) NOT NULL,
  `expired` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL,
  `confirmation_token` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `password_requested_at` datetime DEFAULT NULL,
  `roles` longtext COLLATE utf8_unicode_ci NOT NULL COMMENT '(DC2Type:array)',
  `credentials_expired` tinyint(1) NOT NULL,
  `credentials_expire_at` datetime DEFAULT NULL,
  `facebook_id` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `facebook_access_token` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `linkedin_id` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `linkedin_access_token` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_957A647992FC23A8` (`username_canonical`),
  UNIQUE KEY `UNIQ_957A6479A0D96FBF` (`email_canonical`)
) ENGINE=MYISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `Platform`
--

DROP TABLE IF EXISTS `Platform`;
CREATE TABLE IF NOT EXISTS `Platform` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `logo_url` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `channel_base_url` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `video_base_url` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MYISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `Uploader`
--

DROP TABLE IF EXISTS `Uploader`;
CREATE TABLE IF NOT EXISTS `Uploader` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `platform_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `modified_at` datetime NOT NULL,
  `canonical_username` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `platform_uploader_id` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_9A1DA1356A9AF538` (`canonical_username`),
  UNIQUE KEY `UNIQ_9A1DA13559C08AD0` (`platform_uploader_id`),
  KEY `IDX_9A1DA135FFE6496F` (`platform_id`)
) ENGINE=MYISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=3 ;

--
-- Volcado de datos para la tabla `Uploader`
--

INSERT INTO `Uploader` (`id`, `platform_id`, `created_at`, `modified_at`, `canonical_username`, `platform_uploader_id`) VALUES
(1, NULL, '2014-07-09 17:53:07', '2014-07-09 17:53:07', 'crowdat', '105382666567325085891'),
(2, NULL, '2014-07-11 06:39:26', '2014-07-11 06:39:26', 'pewdiepie', '117663191659499528404');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `Video`
--

DROP TABLE IF EXISTS `Video`;
CREATE TABLE IF NOT EXISTS `Video` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `platform_id` int(11) DEFAULT NULL,
  `channel_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `modified_at` datetime NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `description` longtext COLLATE utf8_unicode_ci,
  `duration` varchar(25) COLLATE utf8_unicode_ci DEFAULT NULL,
  `definition` varchar(25) COLLATE utf8_unicode_ci DEFAULT NULL,
  `thumbnail` varchar(512) COLLATE utf8_unicode_ci DEFAULT NULL,
  `platform_video_id` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `published_at` datetime NOT NULL,
  `last_scrapped` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_BD06F528ACB1005C` (`platform_video_id`),
  KEY `IDX_BD06F528FFE6496F` (`platform_id`),
  KEY `IDX_BD06F52872F5A1AA` (`channel_id`)
) ENGINE=MYISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `VideoStatistics`
--

DROP TABLE IF EXISTS `VideoStatistics`;
CREATE TABLE IF NOT EXISTS `VideoStatistics` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `video_id` int(11) DEFAULT NULL,
  `timestamp` datetime NOT NULL,
  `view_count` bigint(20) NOT NULL,
  `like_count` bigint(20) NOT NULL,
  `dislike_count` bigint(20) NOT NULL,
  `favorite_count` bigint(20) NOT NULL,
  `comment_count` bigint(20) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_AAA86AE429C1004E` (`video_id`)
) ENGINE=MYISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=1 ;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `Channel`
--
ALTER TABLE `Channel`
  ADD CONSTRAINT `FK_6D44B7DB16678C77` FOREIGN KEY (`uploader_id`) REFERENCES `Uploader` (`id`),
  ADD CONSTRAINT `FK_6D44B7DBFFE6496F` FOREIGN KEY (`platform_id`) REFERENCES `Platform` (`id`);

--
-- Filtros para la tabla `ChannelStatistics`
--
ALTER TABLE `ChannelStatistics`
  ADD CONSTRAINT `FK_61CCB02A72F5A1AA` FOREIGN KEY (`channel_id`) REFERENCES `Channel` (`id`);

--
-- Filtros para la tabla `DataRequest`
--
ALTER TABLE `DataRequest`
  ADD CONSTRAINT `FK_EB7BEF4EA76ED395` FOREIGN KEY (`user_id`) REFERENCES `fos_user` (`id`);

--
-- Filtros para la tabla `featuredChannels`
--
ALTER TABLE `featuredChannels`
  ADD CONSTRAINT `FK_DFEB71D072F5A1AA` FOREIGN KEY (`channel_id`) REFERENCES `Channel` (`id`),
  ADD CONSTRAINT `FK_DFEB71D0AC165FEF` FOREIGN KEY (`featured_channel_id`) REFERENCES `Channel` (`id`);

--
-- Filtros para la tabla `Uploader`
--
ALTER TABLE `Uploader`
  ADD CONSTRAINT `FK_9A1DA135FFE6496F` FOREIGN KEY (`platform_id`) REFERENCES `Platform` (`id`);

--
-- Filtros para la tabla `Video`
--
ALTER TABLE `Video`
  ADD CONSTRAINT `FK_BD06F52872F5A1AA` FOREIGN KEY (`channel_id`) REFERENCES `Channel` (`id`),
  ADD CONSTRAINT `FK_BD06F528FFE6496F` FOREIGN KEY (`platform_id`) REFERENCES `Platform` (`id`);

--
-- Filtros para la tabla `VideoStatistics`
--
ALTER TABLE `VideoStatistics`
  ADD CONSTRAINT `FK_AAA86AE429C1004E` FOREIGN KEY (`video_id`) REFERENCES `Video` (`id`);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
