-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 23, 2025 at 02:51 PM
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
-- Database: `stirrin`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` varchar(10) NOT NULL,
  `admin_name` varchar(255) NOT NULL,
  `admin_pswd` varchar(255) NOT NULL,
  `status` enum('active','blocked') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `admin_name`, `admin_pswd`, `status`) VALUES
('adham26', 'Muhammad Adham', '0903', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `category_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`category_name`) VALUES
('Appetizer'),
('Beverage'),
('Dessert'),
('Main Dish');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `comment_id` int(11) NOT NULL,
  `recipe_id` int(11) NOT NULL,
  `user_id` varchar(100) NOT NULL,
  `rating` int(1) DEFAULT 0,
  `comment_text` text DEFAULT NULL,
  `comment_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `community_comments`
--

CREATE TABLE `community_comments` (
  `comment_id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `user_id` varchar(10) NOT NULL,
  `comment_content` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `community_comments`
--

INSERT INTO `community_comments` (`comment_id`, `post_id`, `user_id`, `comment_content`, `created_at`) VALUES
(1, 1, 'dnl0369', 'Definitely repurpose! Reheating the same thing gets boring. I turn leftover roast chicken into chicken salad sandwiches for lunch, and any leftover rice immediately becomes fried rice the next day. It\\\'s like getting two meals for the price of one cooking session! Chili cheese fries sound like a genius idea, by the way. 🤩', '2025-11-23 16:51:00'),
(2, 1, 'carl123', 'I\'m a reheater, mainly because I\'m lazy, but also because if the original dish was good, why mess with perfection? Especially with chili or lasagna, the flavors often meld and get even better on day two after a gentle reheat. I might add a fresh topping (like sour cream or herbs), but I rarely change the base dish. Efficiency wins!', '2025-11-23 16:51:26');

-- --------------------------------------------------------

--
-- Table structure for table `community_posts`
--

CREATE TABLE `community_posts` (
  `post_id` int(11) NOT NULL,
  `user_id` varchar(10) NOT NULL,
  `post_title` varchar(255) NOT NULL,
  `post_content` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `status` enum('pending','verified','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `community_posts`
--

INSERT INTO `community_posts` (`post_id`, `user_id`, `post_title`, `post_content`, `created_at`, `status`) VALUES
(1, 'syifa0903', 'What to do with leftover??', 'Hey foodies! We all love cooking a fantastic meal, but what happens to the leftovers? Are you a passionate repurposer who transforms yesterday\'s dinner into something entirely new, or do you stand firm on reheating the original dish exactly as it was? I made a huge batch of chili last night. Today, should I simply warm it up, or should I get creative and turn it into chili cheese fries or a taco filling?', '2025-11-23 16:00:50', 'verified'),
(2, 'adham269', 'The Spice Level Test!', 'Let\\\'s talk about heat! Whether you sprinkle on a dash of black pepper or douse everything in the hottest ghost pepper sauce you can find, everyone has a personal tolerance and preference for spicy food.\\r\\n\\r\\nAre you someone who thinks \\\'medium\\\' heat is already pushing it, or are you constantly searching for the next level of culinary fire? What\\\'s the spiciest dish you\\\'ve ever truly enjoyed (or instantly regretted)?\\r\\n\\r\\nTell us: What is your personal ideal spice level on a scale of 1 to 10?', '2025-11-23 21:43:19', 'verified');

-- --------------------------------------------------------

--
-- Table structure for table `recipe`
--

CREATE TABLE `recipe` (
  `recipe_id` int(11) NOT NULL,
  `user_id` varchar(10) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `ingredients` text DEFAULT NULL,
  `instructions` text DEFAULT NULL,
  `category_name` varchar(100) NOT NULL,
  `date_submitted` datetime DEFAULT current_timestamp(),
  `status` enum('pending','verified','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `recipe`
--

INSERT INTO `recipe` (`recipe_id`, `user_id`, `title`, `description`, `ingredients`, `instructions`, `category_name`, `date_submitted`, `status`) VALUES
(4, 'dnl0369', 'Pesto Pasta with Chicken', 'A fast, flavorful weeknight meal that combines savory chicken with creamy, bright pesto sauce and tender pasta.', '8 oz pasta (penne, rotini, or fettuccine)\r\n1 large chicken breast, cooked and diced or shredded\r\n1/2 cup basil pesto (store-bought or homemade)\r\n1/4 cup heavy cream or milk\r\n1/4 cup grated Parmesan cheese\r\nSalt and pepper to taste\r\nOptional: Sun-dried tomatoes or cherry tomatoes', 'Cook pasta according to package directions until al dente. Reserve about 1/2 cup of the pasta water before draining.\r\n\r\nIn a large pot or skillet, combine the pesto and heavy cream over low heat. Stir until well combined and warm.\r\n\r\nAdd the cooked chicken and optional tomatoes to the sauce.\r\n\r\nAdd the drained pasta to the sauce. Toss well to coat.\r\n\r\nIf the sauce is too thick, add a splash of the reserved pasta water until the desired consistency is reached.\r\n\r\nStir in the Parmesan cheese, season with salt and pepper, and serve immediately.', 'Main Dish', '2025-11-14 11:36:08', 'verified'),
(5, 'carl123', 'Beef and Broccoli Stir-Fry', 'A popular Chinese-American dish with tender slices of beef and crisp broccoli florets, coated in a sweet and savory ginger-soy sauce.', '1 lb beef flank steak or sirloin, thinly sliced\r\n1 tbsp soy sauce (for marinade)\r\n1 tsp cornstarch (for marinade)\r\n2 cups fresh broccoli florets\r\n1 tbsp cooking oil\r\nFor the Sauce:\r\n1/2 cup beef broth\r\n2 tbsp soy sauce\r\n1 tbsp brown sugar\r\n1 tsp sesame oil\r\n1 tsp grated fresh ginger\r\n1 tsp cornstarch', 'Marinate the beef slices with 1 tbsp soy sauce and 1 tsp cornstarch for 10 minutes.\r\nWhisk together all sauce ingredients in a small bowl and set aside.\r\nHeat oil in a large skillet or wok over medium-high heat. Add beef and stir-fry for 2-3 minutes until browned. Remove beef and set aside.\r\nAdd broccoli florets to the wok and stir-fry for 3-5 minutes until bright green and slightly tender-crisp. Add a splash of water if needed.\r\nPour the prepared sauce mixture into the wok and stir constantly until the sauce thickens and bubbles.\r\nReturn the cooked beef to the wok and toss quickly to coat everything in the sauce.\r\nServe immediately over steamed rice.', 'Main Dish', '2025-11-18 11:43:41', 'verified'),
(10, 'dnl0369', 'Chicken Quesadillas', 'Crispy, cheesy tortillas filled with seasoned chicken. A crowd-pleasing snack or light meal ready in minutes.', '2 cups cooked chicken, shredded\r\n1 tsp taco seasoning\r\n1/4 cup salsa\r\n4 large flour tortillas\r\n1 cup shredded cheese (Monterey Jack or Cheddar)\r\n1 tbsp butter or oil', 'In a bowl, mix the shredded chicken, taco seasoning, and salsa until the chicken is evenly coated.\r\nLightly butter or oil a large non-stick skillet and heat over medium heat.\r\nPlace one tortilla in the skillet. Sprinkle half of the shredded cheese over the tortilla.\r\nSpread half of the seasoned chicken mixture over the cheese.\r\nTop with the second tortilla. Cook for 3-4 minutes until the bottom tortilla is golden brown and crispy.\r\nCarefully flip the quesadilla and cook the other side for another 3-4 minutes until the cheese is melted and gooey.\r\nRepeat with the remaining ingredients. Cut into wedges and serve with sour cream or guacamole.', 'Main Dish', '2025-11-23 15:08:44', 'verified'),
(11, 'carl123', 'Egg Fried Rice', 'A classic, versatile dish that is perfect for using up leftover cooked rice and vegetables. Fast, easy, and satisfying.', '2 cups cold, cooked rice (day-old rice works best)\r\n1 tbsp vegetable oil\r\n1/2 cup chopped onion\r\n1 cup mixed vegetables (peas, carrots, corn)\r\n2 large eggs, lightly beaten\r\n2 tbsp soy sauce\r\n1/2 tsp sesame oil', 'Heat the vegetable oil in a large wok or skillet over medium-high heat.\r\nAdd the onion and mixed vegetables and stir-fry for 3-5 minutes until tender-crisp.\r\nPush the vegetables to one side of the pan. Pour the beaten eggs into the cleared space and scramble until just set.\r\nAdd the cold rice to the pan, breaking up any clumps. Stir-fry everything together for 3-4 minutes until the rice is heated through.\r\nPour in the soy sauce and sesame oil. Toss constantly to coat all the rice evenly.\r\nServe hot, garnished with green onions if desired.', 'Main Dish', '2025-11-23 15:10:06', 'verified'),
(12, 'carl123', 'Beef Tacos', 'A flavorful, customizable, and fun weeknight meal. Seasoned ground beef served in warm tortillas with your favorite toppings.', '1 lb ground beef\r\n1 tbsp cooking oil\r\n1 packet (1 oz) taco seasoning mix\r\n3/4 cup water\r\n12 small corn or flour tortillas\r\nToppings (Suggestions): Shredded lettuce, diced tomatoes, shredded cheese, sour cream, salsa', 'Heat oil in a large skillet over medium-high heat. Add ground beef and cook, breaking it up with a spoon, until fully browned. Drain off excess grease.\r\nStir in the taco seasoning and water. Bring the mixture to a simmer.\r\nReduce heat to low and simmer for 5-7 minutes, stirring occasionally, until the sauce has thickened.\r\nWhile the meat simmers, warm the tortillas (either in a dry skillet, the microwave, or foil in the oven).\r\nSpoon the seasoned beef into the warm tortillas.\r\nTop with your favorite toppings and serve.', 'Main Dish', '2025-11-23 15:11:14', 'verified'),
(17, 'adham269', 'Baked Salmon', 'An incredibly easy and healthy dinner. Salmon fillets are baked until flaky with bright lemon slices and aromatic fresh dill.', '2 salmon fillets (about 6 oz each)\r\n\r\n1 tbsp olive oil\r\n\r\n1/2 lemon, thinly sliced\r\n\r\n1 tbsp fresh dill, chopped\r\n\r\nSalt and black pepper\r\n\r\nOptional: 1 tsp garlic powder', 'Preheat oven to 200°C. Line a baking sheet with parchment paper or foil.\r\nPlace the salmon fillets on the prepared baking sheet.\r\nDrizzle each fillet with olive oil and season generously with salt, pepper, and garlic powder (if using).\r\nSprinkle the fresh dill over the top of the salmon.\r\nLay 2-3 slices of lemon on top of each fillet.\r\nBake for 12-15 minutes, or until the salmon is fully cooked and flakes easily with a fork.\r\nServe immediately with a side of vegetables or rice.', 'Main Dish', '2025-11-23 21:36:42', 'verified');

-- --------------------------------------------------------

--
-- Table structure for table `recipe_images`
--

CREATE TABLE `recipe_images` (
  `image_id` int(11) NOT NULL,
  `recipe_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `type` enum('main','step_1','step_2','other') DEFAULT 'main'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `recipe_images`
--

INSERT INTO `recipe_images` (`image_id`, `recipe_id`, `image_path`, `type`) VALUES
(2, 4, 'uploads/recipes/dnl0369_1763868968.jpg', ''),
(3, 5, 'uploads/recipes/carl123_1763869421.jpg', ''),
(8, 10, 'uploads/recipes/dnl0369_1763881724.jpg', ''),
(9, 11, 'uploads/recipes/carl123_1763881806.jpg', ''),
(10, 12, 'uploads/recipes/carl123_1763881874.jpg', ''),
(11, 17, 'uploads/recipes/adham269_1763905002.jpg', '');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` varchar(10) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `user_pswd` varchar(255) NOT NULL,
  `date_joined` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','blocked') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `user_name`, `user_pswd`, `date_joined`, `status`) VALUES
('adham269', 'Adham', '0903', '2025-11-23 21:11:44', 'active'),
('carl123', 'Haikal', '02468', '2025-11-23 11:19:25', 'active'),
('dnl0369', 'Danial Hamdan', '0369', '2025-11-23 11:19:39', 'active'),
('syifa0903', 'Syifa', '0903', '2025-11-23 15:57:25', 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`category_name`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `recipe_id` (`recipe_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `community_comments`
--
ALTER TABLE `community_comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `community_posts`
--
ALTER TABLE `community_posts`
  ADD PRIMARY KEY (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `recipe`
--
ALTER TABLE `recipe`
  ADD PRIMARY KEY (`recipe_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `recipe_images`
--
ALTER TABLE `recipe_images`
  ADD PRIMARY KEY (`image_id`),
  ADD KEY `recipe_id` (`recipe_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `community_comments`
--
ALTER TABLE `community_comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `community_posts`
--
ALTER TABLE `community_posts`
  MODIFY `post_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `recipe`
--
ALTER TABLE `recipe`
  MODIFY `recipe_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `recipe_images`
--
ALTER TABLE `recipe_images`
  MODIFY `image_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`recipe_id`) REFERENCES `recipe` (`recipe_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `community_comments`
--
ALTER TABLE `community_comments`
  ADD CONSTRAINT `community_comments_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `community_posts` (`post_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `community_comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `community_posts`
--
ALTER TABLE `community_posts`
  ADD CONSTRAINT `community_posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `recipe`
--
ALTER TABLE `recipe`
  ADD CONSTRAINT `recipe_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`);

--
-- Constraints for table `recipe_images`
--
ALTER TABLE `recipe_images`
  ADD CONSTRAINT `recipe_images_ibfk_1` FOREIGN KEY (`recipe_id`) REFERENCES `recipe` (`recipe_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
