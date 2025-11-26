<?php
include('guard_user.php');
include('header.php');
?>
<article>
    <div style="max-width: 1000px; margin: 20px auto; padding: 20px;">
        <!-- Page Header -->
        <div style="text-align: center; margin-bottom: 40px;">
            <h1 style="color: #1f1f1fff; margin-bottom: 10px;">Submit a New Recipe</h1>
            <p style="color: #666; font-size: 1.1em;">Share your recipe with the community!</p>
        </div>
        <!-- Recipe Submission Form -->
        <div style="background: white; border: 2px solid #e1b47aff; border-radius: 10px; padding: 30px; margin-bottom: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3 style="color: #1f1f1fff; margin-top: 0; margin-bottom: 25px; border-bottom: 2px solid #f0f0f0; padding-bottom: 10px;">Recipe Details</h3>
            <form action='submit_process.php' method='POST' enctype="multipart/form-data">
                <!-- Recipe Title -->
                <div style="margin-bottom: 25px;">
                    <label for="title" style="display: block; font-weight: bold; margin-bottom: 8px; color: #333;">Recipe Title</label>
                    <input type="text" name="title" required 
                           style="width: 100%; max-width: 400px; padding: 12px; border: 2px solid #ccccccff; border-radius: 5px; font-size: 1em;"
                           placeholder="Creamy Tomato Pasta">
                </div>
                <!-- Description -->
                <div style="margin-bottom: 25px;">
                    <label for="description" style="display: block; font-weight: bold; margin-bottom: 8px; color: #333;">Short Description</label>
                    <textarea name="description" rows="4" required 
                              style="width: 100%; max-width: 500px; padding: 12px; border: 2px solid #ccccccff; border-radius: 5px; font-size: 1em; resize: vertical;"
                              placeholder="A brief, appetizing summary of your dish."></textarea>
                </div>
                <!-- Ingredients -->
                <div style="margin-bottom: 25px;">
                    <label for="ingredients" style="display: block; font-weight: bold; margin-bottom: 8px; color: #333;">
                        Ingredients (List each ingredient on a new line)</label>
                    <textarea name="ingredients" rows="10" required 
                              style="width: 100%; max-width: 700px; padding: 12px; border: 2px solid #ccccccff; border-radius: 5px; font-size: 1em; resize: vertical; font-family: monospace;"
                              placeholder="1 cup flour&#10;2 eggs&#10;1/2 cup milk&#10;..."></textarea>
                    <small style="color: #666; margin-top: 5px; display: block;">
                        Tip: Enter each ingredient on a separate line for better formatting.</small>
                </div>
                <!-- Instructions -->
                <div style="margin-bottom: 25px;">
                    <label for="instructions" style="display: block; font-weight: bold; margin-bottom: 8px; color: #333;">
                        Instructions
                    </label>
                    <textarea name="instructions" rows="12" required 
                              style="width: 100%; max-width: 700px; padding: 12px; border: 2px solid #ccccccff; border-radius: 5px; font-size: 1em; resize: vertical; font-family: monospace;"
                              placeholder="Step 1: Preheat oven to 350°F&#10;Step 2: Mix dry ingredients in a bowl&#10;Step 3: Add wet ingredients and stir&#10;..."></textarea>
                    <small style="color: #666; margin-top: 5px; display: block;">
                        Tip: Number each step for clarity (Step 1:, Step 2:, etc.)
                    </small>
                </div>
                <!-- Category -->
                <div style="margin-bottom: 25px;">
                    <label for="category_name" style="display: block; font-weight: bold; margin-bottom: 8px; color: #333;">Category</label>
                    <select name="category_name" required 
                            style="width: 100%; max-width: 300px; padding: 12px; border: 2px solid #ccccccff; border-radius: 5px; font-size: 1em; background: white;">
                        <option value="">Select a category</option>
                        <option value="Appetizer">Appetizer</option>
                        <option value="Beverage">Beverage</option>
                        <option value="Dessert">Dessert</option>
                        <option value="Main Dish">Main Dish</option>
                    </select>
                </div>
                <!-- Recipe Image -->
                <div style="margin-bottom: 30px;">
                    <label for="recipe_image" style="display: block; font-weight: bold; margin-bottom: 8px; color: #333;">
                        Recipe Image (Max 2MB, JPG/PNG only)
                    </label>
                    <input type="file" name="recipe_image" accept=".jpg, .jpeg, .png" required
                           style="padding: 8px; border: 2px solid #ccccccff; border-radius: 5px; background: white; cursor: pointer;">
                    <small style="color: #666; margin-top: 5px; display: block;">
                        Supported formats: JPG, JPEG, PNG | Maximum file size: 2MB
                    </small>
                </div>
                <!-- Submit Button -->
                <div style="text-align: center;">
                    <button type="submit" 
                            style="background-color: #e1b47aff; color: black; padding: 15px 40px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; font-size: 1.1em; transition: background-color 0.3s;"
                            onmouseover="this.style.backgroundColor='#9b8e7cff'" 
                            onmouseout="this.style.backgroundColor='#e1b47aff'">
                        Submit Recipe for Review
                    </button>
                </div>
            </form>
        </div>
        <!-- Additional Info Section -->
        <div style="background: #fff0e7ff; border: 1px solid #e1b47aff; border-radius: 8px; padding: 20px; margin-top: 20px;">
            <h4 style="color: #1f1f1fff; margin-top: 0; margin-bottom: 15px;">📝 Submission Guidelines</h4>
            <ul style="color: #666; margin: 0; padding-left: 20px; line-height: 1.6;">
                <li>Ensure your recipe title is clear and descriptive</li>
                <li>Provide accurate measurements and cooking times</li>
                <li>Use high-quality images that showcase your dish</li>
                <li>All recipes will be reviewed before being published</li>
                <li>Make sure ingredients and instructions are easy to follow</li>
            </ul>
        </div>
    </div>
</article>
<footer>
<hr>
&copy 2025 : Stirrin.com
</footer>
</body>
</html>