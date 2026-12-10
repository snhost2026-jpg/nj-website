-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: iconic_interiors
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `iconic_interiors`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `iconic_interiors` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `iconic_interiors`;

--
-- Table structure for table `cms_pages`
--

DROP TABLE IF EXISTS `cms_pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cms_pages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `slug` varchar(64) NOT NULL,
  `title` varchar(200) NOT NULL,
  `subtitle` varchar(400) DEFAULT NULL,
  `hero_banner_image` varchar(255) DEFAULT NULL,
  `content_body` mediumtext DEFAULT NULL,
  `extra_json` text DEFAULT NULL,
  `meta_title` varchar(160) DEFAULT NULL,
  `meta_description` varchar(320) DEFAULT NULL,
  `status` tinyint(3) NOT NULL DEFAULT 1,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cms_pages`
--

LOCK TABLES `cms_pages` WRITE;
/*!40000 ALTER TABLE `cms_pages` DISABLE KEYS */;
INSERT INTO `cms_pages` VALUES (1,'home','Design · Create · Inspire','Complete Interior Design & Decoration Solutions in Bhubaneswar','uploads/site/home-hero.jpg','<p>From the first sketch to the final styling touch, ICONIC INTERIORS delivers turnkey luxury interiors with a single point of accountability.</p>','{\"stats\":[{\"value\":\"500+\",\"label\":\"Projects Completed\"},{\"value\":\"10+\",\"label\":\"Years of Experience\"},{\"value\":\"100%\",\"label\":\"Client Satisfaction\"},{\"value\":\"Bhubaneswar\",\"label\":\"Jagamara, Odisha\"}],\"video_url\":\"https:\\/\\/www.youtube.com\\/watch?v=ScMzIvxBSi4\",\"process\":[{\"step\":\"01\",\"title\":\"Consultation\",\"text\":\"Understand your needs, lifestyle and budget.\"},{\"step\":\"02\",\"title\":\"Design & Planning\",\"text\":\"3D designs, 2D layouts and material selection.\"},{\"step\":\"03\",\"title\":\"Execution\",\"text\":\"Skilled workmanship and transparent supervision.\"},{\"step\":\"04\",\"title\":\"Final Delivery\",\"text\":\"On-time handover with quality assurance.\"}]}','ICONIC INTERIOR | Interior Design & Decoration in Bhubaneswar','Complete interior design & decoration solutions in Jagamara, Bhubaneswar — residential, modular kitchen, wardrobe, office interiors, ceilings, CNC jali and more.',1,'2026-10-31 11:51:01'),(2,'about','More Than Interiors — We Create Lifestyles','At ICONIC INTERIOR, we believe every space has a story. We design, build and transform spaces that are functional, beautiful and truly you.','uploads/site/about-hero.jpg','<p>ICONIC INTERIOR was founded with a simple vision — to bring modern, elegant and functional interior solutions to homes and businesses in Bhubaneswar and beyond.</p><p>What started as a passion for design and craftsmanship has grown into a trusted interior design & decoration company, known for quality, creativity and customer satisfaction.</p><p>We combine innovative designs, premium materials and skilled execution to create spaces that inspire better living and working.</p>','{\"stats\":[{\"value\":\"500+\",\"label\":\"Spaces Transformed\"},{\"value\":\"10+\",\"label\":\"Years of Experience\"},{\"value\":\"100%\",\"label\":\"Happy Clients\"},{\"value\":\"Bhubaneswar\",\"label\":\"Jagamara, Odisha\"}],\"founder\":{\"name\":\"Santosh Kumar Maharana\",\"role\":\"Founder & Principal Designer\",\"bio\":\"With over a decade of hands-on expertise across luxury residences, modular kitchens and commercial fit-outs in Odisha, Santosh leads every ICONIC project with precision and passion.\",\"quote\":\"Our passion is to transform ideas into beautiful spaces. A truly iconic space is not decorated \\u2014 it is lived.\"},\"philosophy\":[{\"title\":\"Our Mission\",\"text\":\"To create functional, aesthetic and personalized interiors that enhance everyday living.\"},{\"title\":\"Our Vision\",\"text\":\"To be the most trusted and innovative interior design company in Odisha.\"},{\"title\":\"Our Values\",\"text\":\"Quality, Creativity, Transparency, Customer Satisfaction and Timely Delivery.\"}],\"features\":[{\"title\":\"End-to-End Solutions\",\"desc\":\"Design to execution under one roof\"},{\"title\":\"Experienced Team\",\"desc\":\"Skilled & professional experts\"},{\"title\":\"Customized Designs\",\"desc\":\"Tailored to your style & space\"},{\"title\":\"On-Time Delivery\",\"desc\":\"We value your time\"},{\"title\":\"Quality Materials\",\"desc\":\"Premium & durable materials\"},{\"title\":\"Customer Satisfaction\",\"desc\":\"Our biggest achievement\"}]}','About Us | ICONIC INTERIOR Bhubaneswar','Learn about ICONIC INTERIOR — leading interior designers in Jagamara, Bhubaneswar. 10+ years of creating beautiful spaces.',1,'2026-10-31 11:51:01'),(3,'services','Signature Services','Six disciplines. One studio. Complete accountability from concept to keys.','uploads/seed/commercial_lobby.jpg','','[]','Interior Design Services — ICONIC INTERIORS','Residential interiors, commercial interiors, modular kitchens, bedroom designs, custom furniture and space planning by ICONIC INTERIORS.',1,'2026-10-31 01:49:44'),(4,'portfolio','The Portfolio','A curated selection of homes, kitchens, bedrooms and workplaces we have brought to life.','uploads/seed/emerald_deco_lounge.jpg','','[]','Interior Design Portfolio — ICONIC INTERIORS','Browse luxury residential, commercial, kitchen and bedroom interior projects completed by ICONIC INTERIORS.',1,'2026-10-31 01:49:44'),(5,'estimator','Interior Cost Estimator','Get an instant, itemised budget range for your home or office in under 60 seconds.','uploads/seed/royal_noir_kitchen.jpg','<p>Estimates are indicative and based on typical scope for the selected property type. A precise, itemised quotation is shared after a site visit and design finalisation.</p>','{\"breakdown\":[{\"label\":\"Modular Kitchen & Wardrobes\",\"pct\":34},{\"label\":\"Living, Dining & Loose Furniture\",\"pct\":22},{\"label\":\"False Ceiling & Lighting\",\"pct\":14},{\"label\":\"Wall Finishes, Panelling & Paint\",\"pct\":12},{\"label\":\"Flooring, Décor & Soft Furnishings\",\"pct\":10},{\"label\":\"Design, Supervision & Project Mgmt.\",\"pct\":8}]}','Interior Design Cost Calculator — ICONIC INTERIORS','Calculate the interior design cost for your 1BHK, 2BHK, 3BHK, villa or office instantly with the ICONIC INTERIORS estimator.',1,'2026-10-31 01:49:44'),(6,'contact','Let\'s Create Your Dream Space Together','We\'re here to help you design beautiful, functional and inspiring spaces. Get in touch with our team in Jagamara, Bhubaneswar today.','uploads/site/contact-hero.jpg','<p>Visit our studio, call us, or drop a WhatsApp message — Santosh Kumar Maharana and the ICONIC team would love to hear about your space.</p>','[]','Contact ICONIC INTERIOR | Bhubaneswar','Contact ICONIC INTERIOR for free consultation and site visits in Jagamara, Bhubaneswar. Call 9778646212 or 9337080037.',1,'2026-10-31 11:51:01');
/*!40000 ALTER TABLE `cms_pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hero_styles`
--

DROP TABLE IF EXISTS `hero_styles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `hero_styles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `style_name` varchar(120) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `room_category` varchar(60) NOT NULL,
  `tagline` varchar(200) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `after_image` varchar(255) DEFAULT NULL,
  `before_image` varchar(255) DEFAULT NULL,
  `color_palette_json` text DEFAULT NULL,
  `materials_json` text DEFAULT NULL,
  `lighting_mode_default` varchar(20) NOT NULL DEFAULT 'warm',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(3) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_hero_styles_slug_room` (`slug`,`room_category`),
  KEY `idx_hero_styles_active_sort` (`is_active`,`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hero_styles`
--

LOCK TABLES `hero_styles` WRITE;
/*!40000 ALTER TABLE `hero_styles` DISABLE KEYS */;
INSERT INTO `hero_styles` VALUES (1,'Royal Noir & Gold','royal-noir-gold','Living Lounge','Midnight drama, gilded edges.','Book-matched black marble, fluted noir panelling and sculptural brass light — an after-dark lounge built for unforgettable evenings.','uploads/hero/20261101_43f7d288d3ce35b96b62.jpg','uploads/hero/20261101_9ddce80ba815f2e3a131.png','[\"#0A0A0A\",\"#1C1C1C\",\"#D4AF37\",\"#F5F0E6\",\"#8A6E2F\"]','[\"Nero Marquina marble, book-matched with gold veining\",\"Matte black fluted panels, PU lacquer\",\"2700K cove lighting + crystal & brass ring chandelier\",\"Brushed gold PVD-coated fittings\",\"Curved bouclé sofa, marble & brass coffee table\"]','warm',10,1),(2,'Royal Noir & Gold','royal-noir-gold','Modular Kitchen','A chef\'s stage in black & gold.','Handleless matte-black modules, a waterfall granite island and faceted brass pendants deliver a kitchen that doubles as a statement bar.','uploads/seed/royal_noir_kitchen.jpg','uploads/seed/before_room_shell.jpg','[\"#0A0A0A\",\"#2B2B2B\",\"#C5A059\",\"#D4AF37\",\"#5C4A2A\"]','{\"Flooring\":\"Smoked oak engineered wood\",\"Wall Finish\":\"Charcoal herringbone stone backsplash\",\"Lighting\":\"Geometric brass pendants + under-cabinet LED\",\"Hardware\":\"Gold profile handles, Blum soft-close\",\"Countertop\":\"Black Cosmic granite waterfall island\"}','noir',11,1),(3,'Royal Noir & Gold','royal-noir-gold','Executive Office','Boardroom-grade presence.','Backlit onyx, fluted noir walls and gold linear light compose a reception and office suite that commands respect at first glance.','uploads/seed/commercial_lobby.jpg','uploads/seed/before_living_shell.jpg','[\"#0A0A0A\",\"#3A3A3A\",\"#D4AF37\",\"#E8D9B5\",\"#7A6A55\"]','{\"Flooring\":\"Grey terrazzo with brass inlay strips\",\"Wall Finish\":\"Black fluted panelling + brushed brass feature\",\"Lighting\":\"Suspended gold linear sculpture\",\"Hardware\":\"Satin brass\",\"Furniture\":\"Backlit onyx reception desk, velvet lounge\"}','warm',12,1),(4,'Modern Minimalist Luxe','modern-minimalist-luxe','Master Bedroom','Quiet luxury, perfectly edited.','Travertine, linen and light oak in a calm, clutter-free composition — warmth without excess, punctuated by slim brass pendants.','uploads/seed/modern_minimal_bedroom.jpg','uploads/seed/before_room_shell.jpg','[\"#F5F1EA\",\"#D8CFC0\",\"#B8A58A\",\"#C5A059\",\"#6B6259\"]','{\"Flooring\":\"Light oak wide-plank engineered wood\",\"Wall Finish\":\"Natural travertine cladding\",\"Lighting\":\"Slim brass drop pendants + concealed downlights\",\"Hardware\":\"Satin brass\",\"Furniture\":\"Low upholstered linen platform bed\"}','daylight',20,1),(5,'Modern Minimalist Luxe','modern-minimalist-luxe','Modular Kitchen','Clean lines, warm touch.','A white quartz waterfall island with oak and ivory handleless modules — a serene kitchen designed for light and flow.','uploads/seed/minimal_kitchen.jpg','uploads/seed/before_room_shell.jpg','[\"#FFFFFF\",\"#EDE7DD\",\"#C8A97E\",\"#C5A059\",\"#8C8C8C\"]','{\"Flooring\":\"Polished micro-concrete\",\"Wall Finish\":\"Hand-glazed ivory zellige tiles\",\"Lighting\":\"Linear brass pendant + natural daylight\",\"Hardware\":\"Push-to-open, Hettich\",\"Countertop\":\"Calacatta-look quartz waterfall\"}','daylight',21,1),(6,'Emerald & Brass Art Deco','emerald-brass-art-deco','Living Lounge','Jazz-age glamour, reimagined.','Lacquered emerald walls with gold inlay, fan sconces and a sunburst marble floor — an Art Deco salon made for entertaining.','uploads/seed/emerald_deco_lounge.jpg','uploads/seed/before_living_shell.jpg','[\"#0B3D2E\",\"#14532D\",\"#C5A059\",\"#F2EBDD\",\"#111111\"]','{\"Flooring\":\"Black & Statuario sunburst marble inlay\",\"Wall Finish\":\"Emerald lacquer panels with brass inlay\",\"Lighting\":\"Fluted glass fan sconces & Deco chandelier\",\"Hardware\":\"Polished brass\",\"Furniture\":\"Curved emerald velvet sofa, fluted brass consoles\"}','noir',30,1),(7,'Neoclassical Ivory & Gold','neoclassical-ivory-gold','Master Bedroom','Palatial calm in ivory and gilt.','Classical mouldings, a tufted ivory headboard and gilded mirrors beneath a crystal chandelier — timeless romance for the master suite.','uploads/seed/neoclassical_bedroom.jpg','uploads/seed/before_room_shell.jpg','[\"#FBF8F1\",\"#EFE6D2\",\"#D4AF37\",\"#B08D57\",\"#8B6F47\"]','{\"Flooring\":\"Herringbone oak parquet\",\"Wall Finish\":\"Ivory boiserie panelling with gilded mouldings\",\"Lighting\":\"Crystal candle chandelier + table lamps\",\"Hardware\":\"Antique gold\",\"Furniture\":\"Tufted headboard bed, gilded console & mirror\"}','daylight',40,1),(8,'Industrial Penthouse','industrial-penthouse','Executive Office','Raw edge, refined finish.','Board-formed concrete, black steel glazing and live-edge walnut — a penthouse office with skyline views and serious character.','uploads/seed/industrial_office.jpg','uploads/seed/before_living_shell.jpg','[\"#2E2E2E\",\"#5A5A5A\",\"#8B5A2B\",\"#C5A059\",\"#D9D4CC\"]','{\"Flooring\":\"Sealed polished concrete + jute rug\",\"Wall Finish\":\"Exposed concrete & black steel-framed glass\",\"Lighting\":\"Edison filament pendants, 2200K\",\"Hardware\":\"Blackened steel\",\"Furniture\":\"Live-edge walnut desk, cognac leather chair\"}','warm',50,1),(9,'Biophilic Zen Luxury','biophilic-zen-luxury','Living Lounge','Nature, brought indoors.','An indoor olive tree, living moss wall and teak beams open onto a courtyard garden — a restorative sanctuary for slow living.','uploads/seed/biophilic_zen_living.jpg','uploads/seed/before_living_shell.jpg','[\"#2F4F2F\",\"#6B8E23\",\"#D8CFC0\",\"#A47551\",\"#C5A059\"]','{\"Flooring\":\"Honed limestone with teak inlay bands\",\"Wall Finish\":\"Preserved moss wall + lime plaster\",\"Lighting\":\"Washi paper pendant + natural daylight\",\"Hardware\":\"Brushed bronze\",\"Furniture\":\"Low linen sofa, rattan lounge chairs\"}','daylight',60,1);
/*!40000 ALTER TABLE `hero_styles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migration`
--

DROP TABLE IF EXISTS `migration`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migration` (
  `version` varchar(180) NOT NULL,
  `apply_time` int(11) DEFAULT NULL,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migration`
--

LOCK TABLES `migration` WRITE;
/*!40000 ALTER TABLE `migration` DISABLE KEYS */;
INSERT INTO `migration` VALUES ('m000000_000000_base',1793391584),('m260101_000001_create_iconic_interiors_schema',1793391585),('m260101_000002_create_products_table',1796725879),('m260101_000003_remove_shop_feature',1796725879);
/*!40000 ALTER TABLE `migration` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `projects`
--

DROP TABLE IF EXISTS `projects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `projects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `service_id` int(11) DEFAULT NULL,
  `category` varchar(40) NOT NULL DEFAULT 'Residential',
  `client_name` varchar(160) DEFAULT NULL,
  `location` varchar(160) DEFAULT NULL,
  `carpet_area` int(11) DEFAULT NULL,
  `budget_tier` varchar(60) DEFAULT NULL,
  `completion_year` smallint(6) DEFAULT NULL,
  `completion_time` varchar(60) DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `before_image` varchar(255) DEFAULT NULL,
  `gallery_images_json` text DEFAULT NULL,
  `summary` text DEFAULT NULL,
  `client_requirements` text DEFAULT NULL,
  `challenge_and_solution` text DEFAULT NULL,
  `is_featured` tinyint(3) NOT NULL DEFAULT 0,
  `is_active` tinyint(3) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `fk_projects_service` (`service_id`),
  KEY `idx_projects_category` (`category`),
  CONSTRAINT `fk_projects_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `projects`
--

LOCK TABLES `projects` WRITE;
/*!40000 ALTER TABLE `projects` DISABLE KEYS */;
INSERT INTO `projects` VALUES (10,'Modern Living Room','modern-living-room',7,'Residential',NULL,'Bhubaneswar',450,NULL,NULL,'45 Days','uploads/site/work-living-room.jpg',NULL,NULL,'A contemporary, open-plan living room with warm ambient cove lighting, premium fluted wall panels, and bespoke leather seating.','Client required a modern aesthetic that balances luxury finishes with durable everyday practicality in Bhubaneswar.','Executed within an expedited 45 Days timeline with custom joinery manufactured off-site and assembled seamlessly.',1,1,'2026-10-31 11:49:25'),(11,'Modular Kitchen','modular-kitchen',9,'Kitchens',NULL,'Jagamara, Bhubaneswar',180,NULL,NULL,'30 Days','uploads/site/work-kitchen.jpg',NULL,NULL,'High-gloss acrylic modular kitchen equipped with tandem boxes, quartz countertop, and ergonomic tall pantry storage.','Client required a modern aesthetic that balances luxury finishes with durable everyday practicality in Jagamara, Bhubaneswar.','Executed within an expedited 30 Days timeline with custom joinery manufactured off-site and assembled seamlessly.',1,1,'2026-10-31 11:49:26'),(12,'Elegant Bedroom','elegant-bedroom',7,'Bedrooms',NULL,'Bhubaneswar',280,NULL,NULL,'35 Days','uploads/site/work-bedroom.jpg',NULL,NULL,'Master bedroom suite with upholstered headboard wall, acoustic wooden slats, and ambient bedside pendant lamps.','Client required a modern aesthetic that balances luxury finishes with durable everyday practicality in Bhubaneswar.','Executed within an expedited 35 Days timeline with custom joinery manufactured off-site and assembled seamlessly.',1,1,'2026-10-31 11:49:27'),(13,'TV Unit Decoration','tv-unit-decoration',11,'Residential',NULL,'Bhubaneswar',120,NULL,NULL,'15 Days','uploads/site/work-tv-unit.jpg',NULL,NULL,'Italian marble backed TV feature wall with warm gold inlays, floating walnut console, and hidden cable management.','Client required a modern aesthetic that balances luxury finishes with durable everyday practicality in Bhubaneswar.','Executed within an expedited 15 Days timeline with custom joinery manufactured off-site and assembled seamlessly.',1,1,'2026-10-31 11:49:28'),(14,'Divine Puja Space','divine-puja-space',12,'Residential',NULL,'Bhubaneswar',90,NULL,NULL,'20 Days','uploads/site/work-puja.jpg',NULL,NULL,'Sacred Mandir interior with CNC om pattern back-lit jali, teak wood temple carvings, and brass bell details.','Client required a modern aesthetic that balances luxury finishes with durable everyday practicality in Bhubaneswar.','Executed within an expedited 20 Days timeline with custom joinery manufactured off-site and assembled seamlessly.',1,1,'2026-10-31 11:49:28'),(15,'Custom Wardrobe','custom-wardrobe',10,'Bedrooms',NULL,'Bhubaneswar',160,NULL,NULL,'25 Days','uploads/site/work-wardrobe.jpg',NULL,NULL,'Floor-to-ceiling tinted glass sliding wardrobe with sensor-activated internal strip lighting and vanity accessories.','Client required a modern aesthetic that balances luxury finishes with durable everyday practicality in Bhubaneswar.','Executed within an expedited 25 Days timeline with custom joinery manufactured off-site and assembled seamlessly.',1,1,'2026-10-31 11:49:29'),(16,'Corporate Office Interior','corporate-office-interior',18,'Commercial',NULL,'Odisha',2400,NULL,NULL,'60 Days','uploads/site/work-office.jpg',NULL,NULL,'Full-scale modern corporate office interior featuring soundproof conference rooms, modular workstations, and executive cabins.','Client required a modern aesthetic that balances luxury finishes with durable everyday practicality in Odisha.','Executed within an expedited 60 Days timeline with custom joinery manufactured off-site and assembled seamlessly.',1,1,'2026-10-31 11:49:30'),(17,'Kids Room Interior','kids-room-interior',8,'Bedrooms',NULL,'Bhubaneswar',200,NULL,NULL,'25 Days','uploads/site/work-kids-room.jpg',NULL,NULL,'Vibrant, safe children bedroom with bunk bed setup, integrated study desk, toy storage, and soft rounded contours.','Client required a modern aesthetic that balances luxury finishes with durable everyday practicality in Bhubaneswar.','Executed within an expedited 25 Days timeline with custom joinery manufactured off-site and assembled seamlessly.',1,1,'2026-10-31 11:49:31'),(18,'Gypsum Ceiling','gypsum-ceiling',20,'Ceilings',NULL,'Bhubaneswar',600,NULL,NULL,'18 Days','uploads/site/work-gypsum.jpg',NULL,NULL,'Multi-tier Saint-Gobain gypsum false ceiling with warm white magnetic track lighting and perimeter cove illumination.','Client required a modern aesthetic that balances luxury finishes with durable everyday practicality in Bhubaneswar.','Executed within an expedited 18 Days timeline with custom joinery manufactured off-site and assembled seamlessly.',1,1,'2026-10-31 11:49:31'),(19,'CNC Partition Panel','cnc-partition-panel',19,'CNC & Jali',NULL,'Bhubaneswar',80,NULL,NULL,'12 Days','uploads/site/work-cnc-panel.jpg',NULL,NULL,'Geometric CNC cutout jali screen dividing dining and drawing areas, finished in gold polyurethane metallic spray.','Client required a modern aesthetic that balances luxury finishes with durable everyday practicality in Bhubaneswar.','Executed within an expedited 12 Days timeline with custom joinery manufactured off-site and assembled seamlessly.',1,1,'2026-10-31 11:49:32'),(20,'Lighting & Electrical','lighting-electrical',21,'Commercial',NULL,'Bhubaneswar',1200,NULL,NULL,'22 Days','uploads/site/work-lighting.jpg',NULL,NULL,'Architectural lighting design with smart dimmer controls, recessed cob lights, and magnetic accent fixtures.','Client required a modern aesthetic that balances luxury finishes with durable everyday practicality in Bhubaneswar.','Executed within an expedited 22 Days timeline with custom joinery manufactured off-site and assembled seamlessly.',1,1,'2026-10-31 11:49:34'),(21,'Custom Furniture','custom-furniture',16,'Furniture','Mr. Ashirbad Das','Odisha',220,'',2026,'20 Days','uploads/site/work-furniture.jpg',NULL,'[]','Solid teak wood 8-seater dining table with resin river accent and bespoke velvet accent armchairs.','Client required a modern aesthetic that balances luxury finishes with durable everyday practicality in Odisha.','Executed within an expedited 20 Days timeline with custom joinery manufactured off-site and assembled seamlessly.',1,1,'2026-10-31 11:51:01');
/*!40000 ALTER TABLE `projects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(160) NOT NULL,
  `slug` varchar(160) NOT NULL,
  `icon_svg_or_class` text DEFAULT NULL,
  `short_description` varchar(500) DEFAULT NULL,
  `full_description` mediumtext DEFAULT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `deliverables_json` text DEFAULT NULL,
  `material_tiers_json` text DEFAULT NULL,
  `gallery_images_json` text DEFAULT NULL,
  `starting_price` decimal(12,2) DEFAULT NULL,
  `meta_title` varchar(160) DEFAULT NULL,
  `meta_description` varchar(320) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(3) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES (7,'Bedroom Interior','bedroom-interior',NULL,'Stylish, comfortable and functional bedrooms tailored to your relaxation and lifestyle.','<p>At ICONIC INTERIOR, our <strong>Bedroom Interior</strong> service is designed around the way you live and work. Stylish, comfortable and functional bedrooms tailored to your relaxation and lifestyle. — planned by our designers and executed by our own skilled team.</p><h3>What\'s included</h3><ul><li>Free site visit and requirement discussion in Bhubaneswar & Odisha</li><li>2D layout and 3D design visualisation</li><li>Material & finish selection with transparent quotation</li><li>Execution by experienced craftsmen with quality checks</li><li>On-time handover and after-service support</li></ul><p>Every project is crafted with creativity, functionality and attention to detail, using premium, long-lasting materials.</p>','uploads/site/svc-bedroom.jpg','[\"Free Site Inspection & Consultation\",\"Custom 2D \\/ 3D Layout Planning\",\"Premium Grade Materials Selection\",\"Skilled Execution & Project Management\",\"Post-handover Warranty & Support\"]','{\"Essential\":\"Marine grade ply, branded laminate & hardware\",\"Luxury Gold\":\"Boiling waterproof ply, acrylic\\/PU finish, Hettich\\/Hafele soft-close fittings\",\"Bespoke Signature\":\"Imported veneers, German fittings, integrated smart lighting & sensors\"}',NULL,45000.00,'Bedroom Interior in Bhubaneswar | ICONIC INTERIOR','Stylish, comfortable and functional bedrooms tailored to your relaxation and lifestyle.',1,1),(8,'Kids Room Interior','kids-room-interior',NULL,'Creative, playful and safe spaces designed for learning, imagination and rest.','<p>At ICONIC INTERIOR, our <strong>Kids Room Interior</strong> service is designed around the way you live and work. Creative, playful and safe spaces designed for learning, imagination and rest. — planned by our designers and executed by our own skilled team.</p><h3>What\'s included</h3><ul><li>Free site visit and requirement discussion in Bhubaneswar & Odisha</li><li>2D layout and 3D design visualisation</li><li>Material & finish selection with transparent quotation</li><li>Execution by experienced craftsmen with quality checks</li><li>On-time handover and after-service support</li></ul><p>Every project is crafted with creativity, functionality and attention to detail, using premium, long-lasting materials.</p>','uploads/site/svc-kids-room.jpg','[\"Free Site Inspection & Consultation\",\"Custom 2D \\/ 3D Layout Planning\",\"Premium Grade Materials Selection\",\"Skilled Execution & Project Management\",\"Post-handover Warranty & Support\"]','{\"Essential\":\"Marine grade ply, branded laminate & hardware\",\"Luxury Gold\":\"Boiling waterproof ply, acrylic\\/PU finish, Hettich\\/Hafele soft-close fittings\",\"Bespoke Signature\":\"Imported veneers, German fittings, integrated smart lighting & sensors\"}',NULL,35000.00,'Kids Room Interior in Bhubaneswar | ICONIC INTERIOR','Creative, playful and safe spaces designed for learning, imagination and rest.',2,1),(9,'Modular Kitchen','modular-kitchen',NULL,'Smart storage, modern ergonomic designs, and durable moisture-resistant finishes for better living.','<p>At ICONIC INTERIOR, our <strong>Modular Kitchen</strong> service is designed around the way you live and work. Smart storage, modern ergonomic designs, and durable moisture-resistant finishes for better living. — planned by our designers and executed by our own skilled team.</p><h3>What\'s included</h3><ul><li>Free site visit and requirement discussion in Bhubaneswar & Odisha</li><li>2D layout and 3D design visualisation</li><li>Material & finish selection with transparent quotation</li><li>Execution by experienced craftsmen with quality checks</li><li>On-time handover and after-service support</li></ul><p>Every project is crafted with creativity, functionality and attention to detail, using premium, long-lasting materials.</p>','uploads/site/svc-modular-kitchen.jpg','[\"Free Site Inspection & Consultation\",\"Custom 2D \\/ 3D Layout Planning\",\"Premium Grade Materials Selection\",\"Skilled Execution & Project Management\",\"Post-handover Warranty & Support\"]','{\"Essential\":\"Marine grade ply, branded laminate & hardware\",\"Luxury Gold\":\"Boiling waterproof ply, acrylic\\/PU finish, Hettich\\/Hafele soft-close fittings\",\"Bespoke Signature\":\"Imported veneers, German fittings, integrated smart lighting & sensors\"}',NULL,85000.00,'Modular Kitchen in Bhubaneswar | ICONIC INTERIOR','Smart storage, modern ergonomic designs, and durable moisture-resistant finishes for better living.',3,1),(10,'Wardrobe / Cupboard','wardrobe-cupboard',NULL,'Customized sliding and hinged storage solutions maximizing floor space and closet organization.','<p>At ICONIC INTERIOR, our <strong>Wardrobe / Cupboard</strong> service is designed around the way you live and work. Customized sliding and hinged storage solutions maximizing floor space and closet organization. — planned by our designers and executed by our own skilled team.</p><h3>What\'s included</h3><ul><li>Free site visit and requirement discussion in Bhubaneswar & Odisha</li><li>2D layout and 3D design visualisation</li><li>Material & finish selection with transparent quotation</li><li>Execution by experienced craftsmen with quality checks</li><li>On-time handover and after-service support</li></ul><p>Every project is crafted with creativity, functionality and attention to detail, using premium, long-lasting materials.</p>','uploads/site/svc-wardrobe.jpg','[\"Free Site Inspection & Consultation\",\"Custom 2D \\/ 3D Layout Planning\",\"Premium Grade Materials Selection\",\"Skilled Execution & Project Management\",\"Post-handover Warranty & Support\"]','{\"Essential\":\"Marine grade ply, branded laminate & hardware\",\"Luxury Gold\":\"Boiling waterproof ply, acrylic\\/PU finish, Hettich\\/Hafele soft-close fittings\",\"Bespoke Signature\":\"Imported veneers, German fittings, integrated smart lighting & sensors\"}',NULL,40000.00,'Wardrobe / Cupboard in Bhubaneswar | ICONIC INTERIOR','Customized sliding and hinged storage solutions maximizing floor space and closet organization.',4,1),(11,'TV Unit Decoration','tv-unit-decoration',NULL,'Elegant entertainment media walls featuring ambient lighting, concealed cabling and display storage.','<p>At ICONIC INTERIOR, our <strong>TV Unit Decoration</strong> service is designed around the way you live and work. Elegant entertainment media walls featuring ambient lighting, concealed cabling and display storage. — planned by our designers and executed by our own skilled team.</p><h3>What\'s included</h3><ul><li>Free site visit and requirement discussion in Bhubaneswar & Odisha</li><li>2D layout and 3D design visualisation</li><li>Material & finish selection with transparent quotation</li><li>Execution by experienced craftsmen with quality checks</li><li>On-time handover and after-service support</li></ul><p>Every project is crafted with creativity, functionality and attention to detail, using premium, long-lasting materials.</p>','uploads/site/svc-tv-unit.jpg','[\"Free Site Inspection & Consultation\",\"Custom 2D \\/ 3D Layout Planning\",\"Premium Grade Materials Selection\",\"Skilled Execution & Project Management\",\"Post-handover Warranty & Support\"]','{\"Essential\":\"Marine grade ply, branded laminate & hardware\",\"Luxury Gold\":\"Boiling waterproof ply, acrylic\\/PU finish, Hettich\\/Hafele soft-close fittings\",\"Bespoke Signature\":\"Imported veneers, German fittings, integrated smart lighting & sensors\"}',NULL,25000.00,'TV Unit Decoration in Bhubaneswar | ICONIC INTERIOR','Elegant entertainment media walls featuring ambient lighting, concealed cabling and display storage.',5,1),(12,'Puja Room','puja-room',NULL,'Spiritual and serene mandir designs with intricate CNC backdrops and brass accents.','<p>At ICONIC INTERIOR, our <strong>Puja Room</strong> service is designed around the way you live and work. Spiritual and serene mandir designs with intricate CNC backdrops and brass accents. — planned by our designers and executed by our own skilled team.</p><h3>What\'s included</h3><ul><li>Free site visit and requirement discussion in Bhubaneswar & Odisha</li><li>2D layout and 3D design visualisation</li><li>Material & finish selection with transparent quotation</li><li>Execution by experienced craftsmen with quality checks</li><li>On-time handover and after-service support</li></ul><p>Every project is crafted with creativity, functionality and attention to detail, using premium, long-lasting materials.</p>','uploads/site/svc-puja-room.jpg','[\"Free Site Inspection & Consultation\",\"Custom 2D \\/ 3D Layout Planning\",\"Premium Grade Materials Selection\",\"Skilled Execution & Project Management\",\"Post-handover Warranty & Support\"]','{\"Essential\":\"Marine grade ply, branded laminate & hardware\",\"Luxury Gold\":\"Boiling waterproof ply, acrylic\\/PU finish, Hettich\\/Hafele soft-close fittings\",\"Bespoke Signature\":\"Imported veneers, German fittings, integrated smart lighting & sensors\"}',NULL,30000.00,'Puja Room in Bhubaneswar | ICONIC INTERIOR','Spiritual and serene mandir designs with intricate CNC backdrops and brass accents.',6,1),(13,'Dressing Table','dressing-table',NULL,'Beauty meets functionality with illuminated mirrors, jewelry drawers and vanity ergonomics.','<p>At ICONIC INTERIOR, our <strong>Dressing Table</strong> service is designed around the way you live and work. Beauty meets functionality with illuminated mirrors, jewelry drawers and vanity ergonomics. — planned by our designers and executed by our own skilled team.</p><h3>What\'s included</h3><ul><li>Free site visit and requirement discussion in Bhubaneswar & Odisha</li><li>2D layout and 3D design visualisation</li><li>Material & finish selection with transparent quotation</li><li>Execution by experienced craftsmen with quality checks</li><li>On-time handover and after-service support</li></ul><p>Every project is crafted with creativity, functionality and attention to detail, using premium, long-lasting materials.</p>','uploads/site/svc-dressing-table.jpg','[\"Free Site Inspection & Consultation\",\"Custom 2D \\/ 3D Layout Planning\",\"Premium Grade Materials Selection\",\"Skilled Execution & Project Management\",\"Post-handover Warranty & Support\"]','{\"Essential\":\"Marine grade ply, branded laminate & hardware\",\"Luxury Gold\":\"Boiling waterproof ply, acrylic\\/PU finish, Hettich\\/Hafele soft-close fittings\",\"Bespoke Signature\":\"Imported veneers, German fittings, integrated smart lighting & sensors\"}',NULL,18000.00,'Dressing Table in Bhubaneswar | ICONIC INTERIOR','Beauty meets functionality with illuminated mirrors, jewelry drawers and vanity ergonomics.',7,1),(14,'Decorative Shelves','decorative-shelves',NULL,'Floating shelves and artistic display partitions to exhibit your books, art and trophies.','<p>At ICONIC INTERIOR, our <strong>Decorative Shelves</strong> service is designed around the way you live and work. Floating shelves and artistic display partitions to exhibit your books, art and trophies. — planned by our designers and executed by our own skilled team.</p><h3>What\'s included</h3><ul><li>Free site visit and requirement discussion in Bhubaneswar & Odisha</li><li>2D layout and 3D design visualisation</li><li>Material & finish selection with transparent quotation</li><li>Execution by experienced craftsmen with quality checks</li><li>On-time handover and after-service support</li></ul><p>Every project is crafted with creativity, functionality and attention to detail, using premium, long-lasting materials.</p>','uploads/site/svc-decorative-shelves.jpg','[\"Free Site Inspection & Consultation\",\"Custom 2D \\/ 3D Layout Planning\",\"Premium Grade Materials Selection\",\"Skilled Execution & Project Management\",\"Post-handover Warranty & Support\"]','{\"Essential\":\"Marine grade ply, branded laminate & hardware\",\"Luxury Gold\":\"Boiling waterproof ply, acrylic\\/PU finish, Hettich\\/Hafele soft-close fittings\",\"Bespoke Signature\":\"Imported veneers, German fittings, integrated smart lighting & sensors\"}',NULL,15000.00,'Decorative Shelves in Bhubaneswar | ICONIC INTERIOR','Floating shelves and artistic display partitions to exhibit your books, art and trophies.',8,1),(15,'Pine Wood Decorations','pine-wood-decorations',NULL,'Natural, warm and elegant pine woodwork adding authentic rustic luxury to any room.','<p>At ICONIC INTERIOR, our <strong>Pine Wood Decorations</strong> service is designed around the way you live and work. Natural, warm and elegant pine woodwork adding authentic rustic luxury to any room. — planned by our designers and executed by our own skilled team.</p><h3>What\'s included</h3><ul><li>Free site visit and requirement discussion in Bhubaneswar & Odisha</li><li>2D layout and 3D design visualisation</li><li>Material & finish selection with transparent quotation</li><li>Execution by experienced craftsmen with quality checks</li><li>On-time handover and after-service support</li></ul><p>Every project is crafted with creativity, functionality and attention to detail, using premium, long-lasting materials.</p>','uploads/site/svc-pine-wood.jpg','[\"Free Site Inspection & Consultation\",\"Custom 2D \\/ 3D Layout Planning\",\"Premium Grade Materials Selection\",\"Skilled Execution & Project Management\",\"Post-handover Warranty & Support\"]','{\"Essential\":\"Marine grade ply, branded laminate & hardware\",\"Luxury Gold\":\"Boiling waterproof ply, acrylic\\/PU finish, Hettich\\/Hafele soft-close fittings\",\"Bespoke Signature\":\"Imported veneers, German fittings, integrated smart lighting & sensors\"}',NULL,28000.00,'Pine Wood Decorations in Bhubaneswar | ICONIC INTERIOR','Natural, warm and elegant pine woodwork adding authentic rustic luxury to any room.',9,1),(16,'Carpentry & Furniture','carpentry-furniture',NULL,'Customized bespoke sofa frames, dining tables, study units and precision woodwork.','<p>At ICONIC INTERIOR, our <strong>Carpentry & Furniture</strong> service is designed around the way you live and work. Customized bespoke sofa frames, dining tables, study units and precision woodwork. — planned by our designers and executed by our own skilled team.</p><h3>What\'s included</h3><ul><li>Free site visit and requirement discussion in Bhubaneswar & Odisha</li><li>2D layout and 3D design visualisation</li><li>Material & finish selection with transparent quotation</li><li>Execution by experienced craftsmen with quality checks</li><li>On-time handover and after-service support</li></ul><p>Every project is crafted with creativity, functionality and attention to detail, using premium, long-lasting materials.</p>','uploads/site/svc-carpentry.jpg','[\"Free Site Inspection & Consultation\",\"Custom 2D \\/ 3D Layout Planning\",\"Premium Grade Materials Selection\",\"Skilled Execution & Project Management\",\"Post-handover Warranty & Support\"]','{\"Essential\":\"Marine grade ply, branded laminate & hardware\",\"Luxury Gold\":\"Boiling waterproof ply, acrylic\\/PU finish, Hettich\\/Hafele soft-close fittings\",\"Bespoke Signature\":\"Imported veneers, German fittings, integrated smart lighting & sensors\"}',NULL,35000.00,'Carpentry & Furniture in Bhubaneswar | ICONIC INTERIOR','Customized bespoke sofa frames, dining tables, study units and precision woodwork.',10,1),(17,'Wooden Ceiling','wooden-ceiling',NULL,'Premium acoustic timber ceilings, rafters and warm architectural overhead paneling.','<p>At ICONIC INTERIOR, our <strong>Wooden Ceiling</strong> service is designed around the way you live and work. Premium acoustic timber ceilings, rafters and warm architectural overhead paneling. — planned by our designers and executed by our own skilled team.</p><h3>What\'s included</h3><ul><li>Free site visit and requirement discussion in Bhubaneswar & Odisha</li><li>2D layout and 3D design visualisation</li><li>Material & finish selection with transparent quotation</li><li>Execution by experienced craftsmen with quality checks</li><li>On-time handover and after-service support</li></ul><p>Every project is crafted with creativity, functionality and attention to detail, using premium, long-lasting materials.</p>','uploads/site/svc-wooden-ceiling.jpg','[\"Free Site Inspection & Consultation\",\"Custom 2D \\/ 3D Layout Planning\",\"Premium Grade Materials Selection\",\"Skilled Execution & Project Management\",\"Post-handover Warranty & Support\"]','{\"Essential\":\"Marine grade ply, branded laminate & hardware\",\"Luxury Gold\":\"Boiling waterproof ply, acrylic\\/PU finish, Hettich\\/Hafele soft-close fittings\",\"Bespoke Signature\":\"Imported veneers, German fittings, integrated smart lighting & sensors\"}',NULL,16000.00,'Wooden Ceiling in Bhubaneswar | ICONIC INTERIOR','Premium acoustic timber ceilings, rafters and warm architectural overhead paneling.',11,1),(18,'Corporate Office Interior','corporate-office-interior',NULL,'Productive, inspiring commercial workplaces, executive cabins, boardrooms and reception lounges.','<p>At ICONIC INTERIOR, our <strong>Corporate Office Interior</strong> service is designed around the way you live and work. Productive, inspiring commercial workplaces, executive cabins, boardrooms and reception lounges. — planned by our designers and executed by our own skilled team.</p><h3>What\'s included</h3><ul><li>Free site visit and requirement discussion in Bhubaneswar & Odisha</li><li>2D layout and 3D design visualisation</li><li>Material & finish selection with transparent quotation</li><li>Execution by experienced craftsmen with quality checks</li><li>On-time handover and after-service support</li></ul><p>Every project is crafted with creativity, functionality and attention to detail, using premium, long-lasting materials.</p>','uploads/site/svc-corporate-office.jpg','[\"Free Site Inspection & Consultation\",\"Custom 2D \\/ 3D Layout Planning\",\"Premium Grade Materials Selection\",\"Skilled Execution & Project Management\",\"Post-handover Warranty & Support\"]','{\"Essential\":\"Marine grade ply, branded laminate & hardware\",\"Luxury Gold\":\"Boiling waterproof ply, acrylic\\/PU finish, Hettich\\/Hafele soft-close fittings\",\"Bespoke Signature\":\"Imported veneers, German fittings, integrated smart lighting & sensors\"}',NULL,120000.00,'Corporate Office Interior in Bhubaneswar | ICONIC INTERIOR','Productive, inspiring commercial workplaces, executive cabins, boardrooms and reception lounges.',12,1),(19,'CNC Designs & Jali Cutting','cnc-designs-jali-cutting',NULL,'Artistic precision laser and CNC patterns in MDF, WPC, Corian and acrylic for partitions.','<p>At ICONIC INTERIOR, our <strong>CNC Designs & Jali Cutting</strong> service is designed around the way you live and work. Artistic precision laser and CNC patterns in MDF, WPC, Corian and acrylic for partitions. — planned by our designers and executed by our own skilled team.</p><h3>What\'s included</h3><ul><li>Free site visit and requirement discussion in Bhubaneswar & Odisha</li><li>2D layout and 3D design visualisation</li><li>Material & finish selection with transparent quotation</li><li>Execution by experienced craftsmen with quality checks</li><li>On-time handover and after-service support</li></ul><p>Every project is crafted with creativity, functionality and attention to detail, using premium, long-lasting materials.</p>','uploads/site/svc-cnc-jali.jpg','[\"Free Site Inspection & Consultation\",\"Custom 2D \\/ 3D Layout Planning\",\"Premium Grade Materials Selection\",\"Skilled Execution & Project Management\",\"Post-handover Warranty & Support\"]','{\"Essential\":\"Marine grade ply, branded laminate & hardware\",\"Luxury Gold\":\"Boiling waterproof ply, acrylic\\/PU finish, Hettich\\/Hafele soft-close fittings\",\"Bespoke Signature\":\"Imported veneers, German fittings, integrated smart lighting & sensors\"}',NULL,18000.00,'CNC Designs & Jali Cutting in Bhubaneswar | ICONIC INTERIOR','Artistic precision laser and CNC patterns in MDF, WPC, Corian and acrylic for partitions.',13,1),(20,'Gypsum Ceiling','gypsum-ceiling',NULL,'Modern false ceiling designs with cove lighting, geometric step-downs and flush LED profiles.','<p>At ICONIC INTERIOR, our <strong>Gypsum Ceiling</strong> service is designed around the way you live and work. Modern false ceiling designs with cove lighting, geometric step-downs and flush LED profiles. — planned by our designers and executed by our own skilled team.</p><h3>What\'s included</h3><ul><li>Free site visit and requirement discussion in Bhubaneswar & Odisha</li><li>2D layout and 3D design visualisation</li><li>Material & finish selection with transparent quotation</li><li>Execution by experienced craftsmen with quality checks</li><li>On-time handover and after-service support</li></ul><p>Every project is crafted with creativity, functionality and attention to detail, using premium, long-lasting materials.</p>','uploads/site/svc-gypsum-ceiling.jpg','[\"Free Site Inspection & Consultation\",\"Custom 2D \\/ 3D Layout Planning\",\"Premium Grade Materials Selection\",\"Skilled Execution & Project Management\",\"Post-handover Warranty & Support\"]','{\"Essential\":\"Marine grade ply, branded laminate & hardware\",\"Luxury Gold\":\"Boiling waterproof ply, acrylic\\/PU finish, Hettich\\/Hafele soft-close fittings\",\"Bespoke Signature\":\"Imported veneers, German fittings, integrated smart lighting & sensors\"}',NULL,15000.00,'Gypsum Ceiling in Bhubaneswar | ICONIC INTERIOR','Modern false ceiling designs with cove lighting, geometric step-downs and flush LED profiles.',14,1),(21,'Electrical Work','electrical-work',NULL,'Safe, concealed and reliable electrical installations, designer mood lighting and automation.','<p>At ICONIC INTERIOR, our <strong>Electrical Work</strong> service is designed around the way you live and work. Safe, concealed and reliable electrical installations, designer mood lighting and automation. — planned by our designers and executed by our own skilled team.</p><h3>What\'s included</h3><ul><li>Free site visit and requirement discussion in Bhubaneswar & Odisha</li><li>2D layout and 3D design visualisation</li><li>Material & finish selection with transparent quotation</li><li>Execution by experienced craftsmen with quality checks</li><li>On-time handover and after-service support</li></ul><p>Every project is crafted with creativity, functionality and attention to detail, using premium, long-lasting materials.</p>','uploads/site/svc-electrical.jpg','[\"Free Site Inspection & Consultation\",\"Custom 2D \\/ 3D Layout Planning\",\"Premium Grade Materials Selection\",\"Skilled Execution & Project Management\",\"Post-handover Warranty & Support\"]','{\"Essential\":\"Marine grade ply, branded laminate & hardware\",\"Luxury Gold\":\"Boiling waterproof ply, acrylic\\/PU finish, Hettich\\/Hafele soft-close fittings\",\"Bespoke Signature\":\"Imported veneers, German fittings, integrated smart lighting & sensors\"}',NULL,12000.00,'Electrical Work in Bhubaneswar | ICONIC INTERIOR','Safe, concealed and reliable electrical installations, designer mood lighting and automation.',15,1);
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `site_settings`
--

DROP TABLE IF EXISTS `site_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_name` varchar(120) NOT NULL,
  `tagline` varchar(160) DEFAULT NULL,
  `owner_name` varchar(120) DEFAULT NULL,
  `phone_primary` varchar(20) DEFAULT NULL,
  `phone_secondary` varchar(20) DEFAULT NULL,
  `whatsapp_number` varchar(20) DEFAULT NULL,
  `email` varchar(191) DEFAULT NULL,
  `address` varchar(500) DEFAULT NULL,
  `working_hours` varchar(160) DEFAULT NULL,
  `map_embed_url` varchar(1000) DEFAULT NULL,
  `facebook_url` varchar(255) DEFAULT NULL,
  `instagram_url` varchar(255) DEFAULT NULL,
  `footer_text` varchar(500) DEFAULT NULL,
  `meta_title` varchar(160) DEFAULT NULL,
  `meta_description` varchar(320) DEFAULT NULL,
  `rate_essential` int(11) NOT NULL DEFAULT 1450,
  `rate_luxury_gold` int(11) NOT NULL DEFAULT 2400,
  `rate_bespoke_signature` int(11) NOT NULL DEFAULT 3800,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `site_settings`
--

LOCK TABLES `site_settings` WRITE;
/*!40000 ALTER TABLE `site_settings` DISABLE KEYS */;
INSERT INTO `site_settings` VALUES (1,'ICONIC INTERIOR','DESIGN · CREATE · INSPIRE','Santosh Kumar Maharana','9778646212','9337080037','919778646212','iconicinterior2026@gmail.com','Jagamara, Bhubaneswar, Odisha, India','Mon - Sat: 9:00 AM - 7:00 PM | Sunday: By Appointment','https://www.google.com/maps?q=Jagamara,+Bhubaneswar,+Odisha&output=embed','https://facebook.com/','https://instagram.com/','ICONIC INTERIOR is a leading Interior Design & Decoration Company based in Jagamara, Bhubaneswar. We specialize in residential, commercial and customized interior solutions, combining creativity, functionality and quality craftsmanship to bring your dream spaces to life.','ICONIC INTERIOR | Interior Design & Decoration in Bhubaneswar','Complete interior design & decoration solutions in Jagamara, Bhubaneswar — residential, modular kitchen, wardrobe, office interiors, ceilings, CNC jali and more.',1450,2400,3800);
/*!40000 ALTER TABLE `site_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_name` varchar(160) NOT NULL,
  `client_role` varchar(160) DEFAULT NULL,
  `project_type` varchar(120) DEFAULT NULL,
  `rating` tinyint(3) NOT NULL DEFAULT 5,
  `review_text` text NOT NULL,
  `client_photo` varchar(255) DEFAULT NULL,
  `is_active` tinyint(3) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials`
--

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
INSERT INTO `testimonials` VALUES (10,'Rakesh Patnaik','Homeowner','Home Interior · Bhubaneswar',5,'ICONIC INTERIOR transformed our 2BHK apartment into a beautiful and functional home. The team understood our requirements perfectly and delivered beyond our expectations. Highly professional and creative!',NULL,1),(11,'Priyanka Das','Homeowner','Modular Kitchen · Jagamara',5,'Excellent design ideas and execution. Our modular kitchen looks amazing! The quality of materials and finishing is top-notch. The team was very supportive throughout the project.',NULL,1),(12,'Amit Kumar','Client','Living Room & Furniture · Bhubaneswar',5,'Very creative team with great attention to detail. From design to final handover, the experience was smooth and satisfying. I love my new TV unit and wardrobe. Highly recommended!',NULL,1),(13,'Sneha Mohanty','Managing Director','Office Interior · Bhubaneswar',5,'Professional, punctual and skilled team. They completed our office interior on time with excellent finishing. Our workspace now looks modern and productive.',NULL,1),(14,'Debasish Rout','Homeowner','Puja Room & Ceiling · Cuttack',5,'Amazing work on our Puja room and wooden ceiling. The craftsmanship and detailing are outstanding. Would definitely recommend ICONIC INTERIOR to anyone.',NULL,1),(15,'Subhashree Sahoo','Client','Complete Home Interior · Bhubaneswar',5,'Great experience! They provided end-to-end service from design to electrical work. Very friendly team and transparent communication. Absolutely satisfied!',NULL,1);
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(64) NOT NULL,
  `auth_key` varchar(32) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `email` varchar(191) NOT NULL,
  `status` smallint(6) NOT NULL DEFAULT 10,
  `created_at` int(11) NOT NULL,
  `updated_at` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES (1,'admin','qfI_FNC1YPKP4T63fQKSGmFdnnSzn6_R','$2y$13$8EUpqNYWgsXeMiwQAATuMOs15HYDJ4ojvmMyCA3kDopyYC22T8w6S','iconicinterior2026@gmail.com',10,1793391585,1796721642);
/*!40000 ALTER TABLE `user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_queries`
--

DROP TABLE IF EXISTS `user_queries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_queries` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(160) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(191) DEFAULT NULL,
  `query_source` enum('Contact Form','Hero Style Customizer','Service Page','Cost Estimator') NOT NULL DEFAULT 'Contact Form',
  `selected_service` varchar(160) DEFAULT NULL,
  `selected_hero_style` varchar(160) DEFAULT NULL,
  `property_type` varchar(60) DEFAULT NULL,
  `carpet_area_sqft` int(11) DEFAULT NULL,
  `finish_tier` varchar(60) DEFAULT NULL,
  `estimated_budget` varchar(120) DEFAULT NULL,
  `preferred_location` varchar(160) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` enum('New','Contacted','Site Visit Scheduled','Quotation Sent','Converted','Closed') NOT NULL DEFAULT 'New',
  `admin_notes` text DEFAULT NULL,
  `is_read` tinyint(3) NOT NULL DEFAULT 0,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_uq_status` (`status`),
  KEY `idx_uq_source` (`query_source`),
  KEY `idx_uq_is_read` (`is_read`),
  KEY `idx_uq_created` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_queries`
--

LOCK TABLES `user_queries` WRITE;
/*!40000 ALTER TABLE `user_queries` DISABLE KEYS */;
INSERT INTO `user_queries` VALUES (1,'Dr. Rakesh Tripathy','+91 9437012345','rakesh@example.com','Contact Form','Residential Interiors',NULL,NULL,NULL,NULL,'','Patia, Bhubaneswar','Need full interior design for a 3BHK apartment.','New',NULL,1,NULL,'2026-10-31 02:20:42','2026-10-31 02:25:34'),(2,'Rasmi','9827317265','csdcsd@gmail.com','Contact Form','Residential Interiors',NULL,'',NULL,NULL,'','csacsd','Hello, I would like to book an interior consultation with ICONIC INTERIORS.','New',NULL,1,'::1','2026-10-31 02:34:22','2026-11-17 19:15:31');
/*!40000 ALTER TABLE `user_queries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'iconic_interiors'
--

--
-- Dumping routines for database 'iconic_interiors'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-10 16:34:37
