-- sample_data.sql
-- Fictional sample data for Crumbly (users, recipes, comments).
-- Import AFTER database.sql. All names and e-mail addresses are made up.
-- Only password HASHES are stored here. The demo passwords are NOT in this file.

INSERT INTO users (username, email, password, role) VALUES
('demo_member', 'member@example.com', '$2y$10$t9hTLjPxBpqANklLULaaa.pjr4TIf3dZoFMnHzvy94shasHSs6ouW', 'member'),
('demo_cook',   'cook@example.com',   '$2y$10$Sc5Gq2OLR919O03c/I3YCux3ANId9plDFxkbl9nUq.uG4golZewG2',   'member'),
('demo_admin',  'admin@example.com',  '$2y$10$DlpkdyWAILaSdkLjZxAW.enr.2GMpuiRD4DvUOXaiI6yp/WtO3dPC',  'admin');

-- Recipes (user and category are looked up by name, so no ids are hard-coded).
-- The photo files live in the uploads/ folder.
INSERT INTO recipes (user_id, category_id, title, ingredients, instructions, image) VALUES
(
  (SELECT id FROM users WHERE username = 'demo_member'),
  (SELECT id FROM categories WHERE name = 'Breakfast'),
  'Fluffy Pancakes',
  '2 eggs\n1 cup of milk\n1 cup of flour\n1 packet of vanilla\n1 tablespoon of sugar\n1 teaspoon of baking powder\nbutter for the pan',
  'Whisk the eggs, milk and sugar. Add the flour, baking powder and vanilla and mix until smooth.\nHeat a little butter in a pan. Pour in a spoonful of batter and cook for about 2 minutes on each side until golden.\nServe warm with fruit or honey.',
  'sample-pancakes.jpg'
),
(
  (SELECT id FROM users WHERE username = 'demo_cook'),
  (SELECT id FROM categories WHERE name = 'Soups'),
  'Red Lentil Soup',
  '1 cup of red lentils\n1 onion\n1 carrot\n1 potato\n4 cups of water\n1 tablespoon of butter\n1 teaspoon of salt\nlemon to serve',
  'Chop the onion, carrot and potato. Fry the onion in butter for 3 minutes.\nAdd the vegetables, lentils, water and salt. Boil, then simmer for 25 minutes.\nBlend until smooth and serve with a squeeze of lemon.',
  'sample-lentil-soup.jpg'
),
(
  (SELECT id FROM users WHERE username = 'demo_member'),
  (SELECT id FROM categories WHERE name = 'Main Course'),
  'Potato Gratin',
  '4 potatoes\n1 cup of cream\n1 cup of grated cheese\n2 cloves of garlic\nsalt and pepper\n1 tablespoon of butter',
  'Peel the potatoes and slice them thinly. Rub a baking dish with butter and garlic.\nLayer the potatoes with cream, cheese, salt and pepper.\nBake at 180 degrees for 45 minutes until golden on top.',
  'sample-potato-gratin.jpg'
),
(
  (SELECT id FROM users WHERE username = 'demo_cook'),
  (SELECT id FROM categories WHERE name = 'Pasta'),
  'Tomato Basil Pasta',
  '250 g of pasta\n4 ripe tomatoes\n2 cloves of garlic\n2 tablespoons of olive oil\na handful of basil\nsalt',
  'Boil the pasta in salted water until it is just tender.\nCook the garlic and chopped tomatoes in olive oil for 10 minutes.\nMix the sauce with the pasta and tear the basil over the top.',
  'sample-tomato-pasta.jpg'
),
(
  (SELECT id FROM users WHERE username = 'demo_member'),
  (SELECT id FROM categories WHERE name = 'Salads'),
  'Warm Potato Salad',
  '3 potatoes\n2 eggs\n1 pickle\n2 tablespoons of mayonnaise\n1 spring onion\nsalt and pepper',
  'Boil the potatoes and the eggs until soft and hard-boiled.\nChop everything into small pieces while the potatoes are still warm.\nMix with mayonnaise, spring onion, salt and pepper.',
  'sample-potato-salad.jpg'
),
(
  (SELECT id FROM users WHERE username = 'demo_cook'),
  (SELECT id FROM categories WHERE name = 'Desserts'),
  'Chocolate Brownies',
  '150 g of dark chocolate\n100 g of butter\n3 eggs\n1 cup of sugar\n3/4 cup of flour\n1 pinch of salt',
  'Melt the chocolate and butter together and let them cool a little.\nWhisk the eggs with the sugar, then stir in the chocolate mixture, flour and salt.\nBake in a lined tin at 175 degrees for 25 minutes. The middle should stay soft.',
  'sample-brownies.jpg'
);

-- Comments (written by the other demo user)
INSERT INTO comments (user_id, recipe_id, comment) VALUES
((SELECT id FROM users WHERE username = 'demo_cook'),   (SELECT id FROM recipes WHERE title = 'Fluffy Pancakes'),   'Made these for breakfast today. They came out really fluffy!'),
((SELECT id FROM users WHERE username = 'demo_member'), (SELECT id FROM recipes WHERE title = 'Red Lentil Soup'),   'Simple and warming. I added a little cumin at the end.'),
((SELECT id FROM users WHERE username = 'demo_cook'),   (SELECT id FROM recipes WHERE title = 'Potato Gratin'),     'The garlic makes all the difference. Thank you for sharing.');
