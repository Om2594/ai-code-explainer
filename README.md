# 💻 AI-Powered Code Explainer

A web-based application that uses Claude AI to analyze and explain code snippets in Python and JavaScript. Get instant explanations, complexity analysis, optimizations, and code comparisons with an intuitive web interface.

## 🎯 Overview

The AI Code Explainer is designed to help developers understand code quickly and efficiently. Simply paste your code, and our AI-powered backend will:

- Generate a clear, plain-English explanation (2-4 sentences)
- Identify key components (functions, classes, imports, loops, etc.)
- Analyze time and space complexity
- Suggest optimized versions of the code
- Display side-by-side diffs of original vs. optimized code

## ✨ Key Features

### MVP Features (Completed)
- ✅ Accept Python and JavaScript code snippets
- ✅ AI-powered explanations using Claude API
- ✅ Key component extraction and highlighting
- ✅ User snippet history/storage
- ✅ Beautiful, responsive web UI
- ✅ Authentication system

### Bonus Features (Completed)
- ✅ AI-suggested code optimizations
- ✅ Side-by-side diff view (original vs. optimized)
- ✅ Automatic time/space complexity analysis
- ✅ Performance issue detection

## 🏗️ System Architecture

### Technology Stack

```
Frontend:
  - Blade Templates (Laravel templating engine)
  - Tailwind CSS (styling)
  - Highlight.js (code syntax highlighting)
  - Vanilla JavaScript (interactivity)

Backend:
  - Laravel 12 (PHP framework)
  - Claude AI API (via jordandalton/anthropic-sdk-php)
  
Database:
  - SQLite (local development)
  - Can be switched to MySQL/PostgreSQL in production

Code Analysis:
  - PHP-Parser (AST parsing for PHP-like structures)
  - Regex-based parsing (Python & JavaScript)
  - Custom code complexity detection

Code Comparison:
  - jfcherng/php-diff (generates HTML diffs)
```

### Architecture Diagram

```
┌─────────────────────┐
│   Web Interface     │
│  (Blade + Tailwind) │
└──────────┬──────────┘
           │ (HTTP Requests)
           ▼
┌─────────────────────────────────┐
│   Laravel Application            │
│                                  │
│  ┌──────────────────────────┐   │
│  │ CodeSnippetController    │   │
│  │  - Store snippets        │   │
│  │  - Retrieve snippets     │   │
│  │  - Delete snippets       │   │
│  └──────────────────────────┘   │
│           │                      │
│  ┌────────┴────────────────────┐│
│  │  Services Layer             ││
│  │                             ││
│  │ CodeExplainerService        ││
│  │  - explain()                ││
│  │  - optimize()               ││
│  │  - analyzeComplexity()      ││
│  │                             ││
│  │ CodeAnalyzerService         ││
│  │  - extractKeyParts()        ││
│  │  - detectPerformanceIssues()││
│  └─────────────────────────────┘│
│           │                      │
└───────────┼──────────────────────┘
            │
    ┌───────┴───────┬──────────────┐
    │               │              │
    ▼               ▼              ▼
┌──────────────┐  ┌──────────┐  ┌──────────┐
│ Claude API   │  │ Database │  │ php-diff │
│ (via SDK)    │  │ (SQLite) │  │ Library  │
└──────────────┘  └──────────┘  └──────────┘
```

### Database Schema

```sql
-- code_snippets table
CREATE TABLE code_snippets (
  id BIGINT PRIMARY KEY,
  user_id BIGINT FOREIGN KEY,
  language VARCHAR(50) -- 'python' or 'javascript'
  code LONGTEXT,
  explanation LONGTEXT,
  optimized_code LONGTEXT,
  complexity_analysis JSON, -- {time: "O(n)", space: "O(1)"}
  title VARCHAR(255),
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
```

### API Endpoints

```
POST /snippets
  - Submit code for analysis
  - Request: {language, code, title}
  - Response: {success, snippet, keyParts}

GET /snippets
  - List user's snippets (paginated)
  - Response: {data: [...], links: {...}, meta: {...}}

GET /snippets/{id}
  - Get specific snippet with diff
  - Response: {snippet, diff}

DELETE /snippets/{id}
  - Delete a snippet
  - Response: {success}
```

## 🚀 Getting Started

### Prerequisites

- PHP 8.2+
- Composer
- SQLite or MySQL
- Claude API Key (from [Anthropic Console](https://console.anthropic.com))

### Installation

1. **Clone the repository**
```bash
git clone <repository-url>
cd ai-code-explainer
```

2. **Install dependencies**
```bash
composer install
```

3. **Setup environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Add your Claude API key**
Edit `.env` and add:
```env
ANTHROPIC_API_KEY=your_actual_api_key_here
```

Get your key from: https://console.anthropic.com/account/keys

5. **Setup database**
```bash
php artisan migrate
```

6. **Start the server**
```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## 💡 Technical Decisions

### 1. Why Claude API?

**Decision:** Use Anthropic's Claude AI via the `jordandalton/anthropic-sdk-php` SDK

**Reasoning:**
- Claude has excellent code understanding capabilities
- Strong performance for code analysis and optimization tasks
- Reliable API with good documentation
- Good SDK support for PHP/Laravel ecosystem
- Competitive pricing model

**Alternatives considered:**
- OpenAI GPT-4: More expensive, less focus on code analysis
- Mistral: Limited SDK support
- Local models: Too resource-intensive for web deployment

### 2. Why Laravel for Backend?

**Decision:** Laravel 12 framework for the backend

**Reasoning:**
- Rapid development with built-in features (Auth, migrations, ORM)
- Excellent Eloquent ORM for data management
- Large ecosystem and community support
- Easy service-layer architecture for clean code
- Built-in testing framework
- Great documentation

### 3. Why Regex-Based Parsing Over Full AST?

**Decision:** Use regex patterns for Python/JavaScript analysis

**Reasoning:**
- Lightweight and fast for MVP requirements
- No need for full syntax tree for basic analysis
- Covers 80% of use cases (functions, classes, imports)
- Reduces dependencies and complexity
- Easy to extend

**Future improvement:** Could integrate full AST parsers like tree-sitter for more advanced analysis

### 4. Why SQLite for MVP?

**Decision:** SQLite for local development and MVP

**Reasoning:**
- Zero setup required
- Perfect for MVP testing
- Easy to migrate to PostgreSQL/MySQL when scaling
- No external database dependency

**Production:** Recommend PostgreSQL for better concurrency and performance

## 🔍 How We Handle Hallucinations and Code Accuracy

### 1. Limitation Disclosure
- UI clearly states this is AI-powered and may contain errors
- Encourages users to verify explanations with documentation
- Users are responsible for code review

### 2. Prompt Engineering
- Specific prompts for each task (explanation, optimization, complexity)
- Constraints in prompts to limit response scope
- Examples in prompts to guide output format

### 3. Output Validation
```php
// In CodeExplainerService:
- Verify optimized code is returned with proper formatting
- Parse complexity responses with regex to extract O() notation
- Validate JSON structure for complexity_analysis
```

### 4. Code Parsing Validation
```php
// CodeAnalyzerService performs:
- Regex validation before extraction
- Key component verification
- Performance anti-pattern detection
```

### 5. User Feedback Loop
- Users can see both original and optimized code side-by-side
- Diffs highlight exactly what changed
- Complexity analysis is displayed with explanation

### 6. Transparency
- Show Claude's raw response in UI when appropriate
- Display confidence indicators for complex analyses
- Encourage code review before using suggestions

## 📦 Dependencies

Key packages installed:

```json
{
  "jordandalton/anthropic-sdk-php": "Claude API integration",
  "nikic/php-parser": "PHP code parsing",
  "jfcherng/php-diff": "Code comparison and diffs",
  "laravel/framework": "Core framework",
  "laravel/breeze": "Authentication scaffolding"
}
```

## 📊 Detected Code Patterns

The application automatically detects:

**Complexity Patterns:**
- Simple loops: O(n)
- Nested loops: O(n²)
- Recursion: O(2^n), O(n!)
- Binary search: O(log n)
- Hash operations: O(1)

**Code Components:**
- Function definitions
- Class declarations
- Import statements
- Loop structures
- Conditional blocks
- Async operations (JavaScript)

## 📈 Future Enhancements

### Phase 2 (Medium Priority)
- [ ] Support for additional languages (Java, C++, Go, Rust)
- [ ] Batch analysis (multiple snippets at once)
- [ ] Snippet sharing and public repository
- [ ] Code execution for safe languages (Python sandbox)
- [ ] Comments/annotations on snippets

### Phase 3 (Long-term)
- [ ] Real-time collaboration (multiple users on one snippet)
- [ ] Integration with GitHub (analyze from repos)
- [ ] IDE extensions (VS Code, IntelliJ)
- [ ] Mobile app
- [ ] Team/organization features
- [ ] Advanced metrics and analytics

## 🧪 Testing

### Manual Testing Checklist
- [ ] Create account and login
- [ ] Submit Python snippet and verify explanation
- [ ] Submit JavaScript snippet and verify explanation
- [ ] Check complexity analysis output
- [ ] View optimized code and diff
- [ ] View snippet history
- [ ] Delete snippet

### Example Test Cases

**Python Test:**
```python
def fibonacci(n):
    if n <= 1:
        return n
    return fibonacci(n-1) + fibonacci(n-2)
```

**JavaScript Test:**
```javascript
function quickSort(arr) {
    if (arr.length <= 1) return arr;
    const pivot = arr[0];
    return [
        ...quickSort(arr.filter(x => x < pivot)),
        pivot,
        ...quickSort(arr.filter(x => x > pivot))
    ];
}
```

## 📝 Project Structure

```
ai-code-explainer/
├── app/
│   ├── Http/Controllers/
│   │   └── CodeSnippetController.php
│   ├── Models/
│   │   ├── CodeSnippet.php
│   │   └── User.php
│   ├── Services/
│   │   ├── CodeExplainerService.php
│   │   └── CodeAnalyzerService.php
│   └── Providers/
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
├── resources/
│   ├── views/
│   │   ├── welcome.blade.php
│   │   └── dashboard.blade.php
│   └── css/
├── routes/
│   └── web.php
├── config/
│   └── services.php
├── composer.json
├── .env
└── README.md
```

## 🚀 Deployment

### Prerequisites
- Production server with PHP 8.2+
- PostgreSQL or MySQL
- Claude API key

### Steps
```bash
composer install --no-dev
php artisan migrate --force
php artisan config:cache
php artisan route:cache
```

## 📞 Support & Questions

For issues or questions, please contact the development team.

## 📄 License

MIT License - See LICENSE file for details

## 👨‍💻 Author

Built with ❤️ for developers learning code understanding with AI.

---

**Challenge:** AI-Powered Code Explainer MVP  
**Deadline:** 2 Business Days  
**Status:** ✅ Complete
# ai-code-explainer
