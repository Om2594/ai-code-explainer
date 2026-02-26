# 🚀 Quick Start Guide - AI Code Explainer

## Prerequisites

Before running this application, make sure you have:
- PHP 8.2 or higher
- Composer
- Claude API Key (get it from https://console.anthropic.com/account/keys)

## Installation Steps

### 1. Clone/Download the Project
```bash
cd /Users/omprakashchoudhary/ai-code-explainer
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Add Your Claude API Key
Edit the `.env` file and update:
```env
ANTHROPIC_API_KEY=sk-ant-your-actual-key-here
```

### 5. Setup Database
```bash
php artisan migrate
```

### 6. Start the Development Server
```bash
php artisan serve
```

The application will be available at: **http://localhost:8000**

## Testing the Application

### 1. Access the Landing Page
- Visit: http://localhost:8000
- You should see the AI Code Explainer landing page

### 2. Create an Account
- Click "Register" on the landing page
- Fill in your details (Name, Email, Password)
- Click "Register"

### 3. Log In
- You'll be redirected to the login page
- Use your credentials to log in
- You'll be redirected to the dashboard

### 4. Test Code Explanation
#### Test 1: Simple Python Function
1. On the dashboard, paste this code:
```python
def factorial(n):
    if n == 0:
        return 1
    return n * factorial(n - 1)
```
2. Select "Python" as language
3. Click "Analyze Code"
4. You should see:
   - Plain-English explanation
   - Key components (functions, recursion)
   - Time Complexity: O(n)
   - Space Complexity: O(n)
   - Optimized version suggestion

#### Test 2: JavaScript Algorithm
1. Paste this code:
```javascript
function bubbleSort(arr) {
    let n = arr.length;
    for (let i = 0; i < n - 1; i++) {
        for (let j = 0; j < n - i - 1; j++) {
            if (arr[j] > arr[j + 1]) {
                [arr[j], arr[j + 1]] = [arr[j + 1], arr[j]];
            }
        }
    }
    return arr;
}
```
2. Select "JavaScript" as language
3. Click "Analyze Code"
4. View results including:
   - Algorithm explanation
   - Nested loop detection
   - Complexity analysis
   - Optimized version (e.g., using array methods)

### 5. View Optimizations
- Scroll down to see the "Optimized Code" section
- Check the "Diff" view to see original vs. optimized

### 6. View Snippet History
- Check the "Recent Snippets" section on the right
- Click any snippet to reload it
- Delete snippets if needed

## Troubleshooting

### Problem: "ANTHROPIC_API_KEY is missing"
**Solution:** Make sure you added your actual Claude API key to `.env`
```env
ANTHROPIC_API_KEY=your_actual_key_here
```

### Problem: "Connection refused"
**Solution:** Make sure the Laravel server is running:
```bash
php artisan serve
```

### Problem: "Database error"
**Solution:** Run migrations:
```bash
php artisan migrate
```

### Problem: "Class not found"
**Solution:** Regenerate autoloader:
```bash
composer dump-autoload
```

## Project Files Overview

### Key Files
- **routes/web.php** - Application routes
- **app/Http/Controllers/CodeSnippetController.php** - Main controller
- **app/Services/CodeExplainerService.php** - AI API integration
- **app/Services/CodeAnalyzerService.php** - Code analysis
- **app/Models/CodeSnippet.php** - Database model
- **resources/views/dashboard.blade.php** - Main UI
- **config/services.php** - API configuration
- **.env** - Environment variables (keep secure!)

### Key Dependencies
- **jordandalton/anthropic-sdk-php** - Claude API integration
- **jfcherng/php-diff** - Code diff generation
- **laravel/framework** - Web framework
- **laravel/breeze** - Authentication

## Code Quality Checks

### Check for Errors
```bash
php artisan tinker
# Type: CodeSnippet::all();
# Should return empty array initially
```

### Verify Routes
```bash
php artisan route:list
```

### Test Database Connection
```bash
php artisan tinker
# Type: DB::connection()->getPdo();
# Should not throw an error
```

## Example API Flow

1. **User submits code:**
   ```
   POST /snippets
   {
     "language": "python",
     "code": "def hello(): print('world')",
     "title": "Hello Function"
   }
   ```

2. **Backend processes:**
   - Analyzes code structure
   - Calls Claude API for explanation
   - Gets optimization suggestion
   - Analyzes complexity
   - Generates code diff

3. **Response returned:**
   ```json
   {
     "success": true,
     "snippet": {
       "id": 1,
       "explanation": "This function prints 'world' to the console.",
       "complexity_analysis": {
         "time": "O(1)",
         "space": "O(1)"
       }
     }
   }
   ```

## Performance Notes

- First request: ~3-5 seconds (Claude API response time)
- Subsequent views: Instant (cached from database)
- Diff generation: <1 second

## Security Tips

1. Never commit `.env` file to git
2. Keep API key secret (use environment variables)
3. Consider adding rate limiting for production
4. Use HTTPS in production
5. Keep Laravel and dependencies updated

## Next Steps

1. Try different code snippets
2. Explore the generated optimizations
3. Check complexity analysis accuracy
4. Review the GitHub repository
5. Deploy to production (see README.md for details)

---

**Need help?** Check the main README.md or contact the development team.
