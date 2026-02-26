<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Code Explainer - Understand Code Instantly</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
    <!-- Navigation -->
    <nav class="bg-slate-800 border-b border-slate-700 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent">
                    💻 AI Code Explainer
                </h1>
                <div class="flex gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-slate-300 hover:text-white px-4 py-2 transition">
                            Login
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white px-4 py-2 rounded-lg transition">
                                Register
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Left Column -->
            <div class="text-slate-100">
                <h2 class="text-5xl font-bold mb-6 leading-tight">
                    Understand Any Code
                    <span class="bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent">Instantly</span>
                </h2>
                <p class="text-xl text-slate-300 mb-8">
                    Ever struggled to understand what a code snippet does? Our AI-powered tool breaks down Python and JavaScript code into clear, simple explanations.
                </p>
                
                <div class="space-y-4 mb-8">
                    <div class="flex items-start gap-3">
                        <span class="text-blue-400 text-2xl">✓</span>
                        <div>
                            <h3 class="text-lg font-semibold text-slate-100">Plain-English Explanations</h3>
                            <p class="text-slate-400">Get 2-4 sentence summaries of what code does</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="text-purple-400 text-2xl">✓</span>
                        <div>
                            <h3 class="text-lg font-semibold text-slate-100">Key Components Highlighted</h3>
                            <p class="text-slate-400">See functions, classes, imports, and more at a glance</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="text-green-400 text-2xl">✓</span>
                        <div>
                            <h3 class="text-lg font-semibold text-slate-100">Complexity Analysis</h3>
                            <p class="text-slate-400">Understand time and space complexity automatically</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="text-yellow-400 text-2xl">✓</span>
                        <div>
                            <h3 class="text-lg font-semibold text-slate-100">AI-Suggested Optimizations</h3>
                            <p class="text-slate-400">See improved versions with diff comparisons</p>
                        </div>
                    </div>
                </div>

                @auth
                    <a href="{{ route('dashboard') }}" class="inline-block bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white font-bold py-3 px-8 rounded-lg transition transform hover:scale-105">
                        Start Analyzing Code →
                    </a>
                @else
                    <a href="{{ route('register') }}" class="inline-block bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white font-bold py-3 px-8 rounded-lg transition transform hover:scale-105">
                        Get Started Free →
                    </a>
                @endauth
            </div>

            <!-- Right Column - Code Example -->
            <div class="bg-slate-800 rounded-lg shadow-xl border border-slate-700 p-6">
                <p class="text-slate-400 text-sm mb-4">Example: Python fibonacci function</p>
                <pre class="bg-slate-900 text-slate-100 p-4 rounded text-sm overflow-x-auto mb-6"><code>def fibonacci(n):
    if n <= 1:
        return n
    return fibonacci(n-1) + fibonacci(n-2)</code></pre>
                
                <p class="text-slate-300 mb-4">
                    <strong>AI Explanation:</strong>
                </p>
                <p class="text-slate-400 mb-6">
                    This function calculates the nth Fibonacci number using recursion. It returns the input directly if n is 0 or 1, otherwise it recursively calls itself twice and returns their sum. This is elegant but inefficient for large values due to exponential time complexity and repeated calculations.
                </p>

                <div class="border-t border-slate-700 pt-4">
                    <p class="text-yellow-400 font-semibold mb-2">⏱️ Complexity Analysis:</p>
                    <p class="text-slate-400 text-sm">
                        <strong>Time:</strong> O(2^n) - exponential growth<br>
                        <strong>Space:</strong> O(n) - call stack depth
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="bg-slate-800 border-t border-slate-700 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-12 text-slate-100">
                Powerful Features for Every Developer
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-slate-700 rounded-lg p-6 border border-slate-600">
                    <div class="text-4xl mb-4">🐍</div>
                    <h3 class="text-xl font-bold mb-2 text-slate-100">Python Support</h3>
                    <p class="text-slate-400">
                        Analyze Python code including functions, classes, imports, loops, and complex logic.
                    </p>
                </div>

                <div class="bg-slate-700 rounded-lg p-6 border border-slate-600">
                    <div class="text-4xl mb-4">🌐</div>
                    <h3 class="text-xl font-bold mb-2 text-slate-100">JavaScript Ready</h3>
                    <p class="text-slate-400">
                        Break down JavaScript code with async/await, ES6+ features, and modern patterns.
                    </p>
                </div>

                <div class="bg-slate-700 rounded-lg p-6 border border-slate-600">
                    <div class="text-4xl mb-4">✅</div>
                    <h3 class="text-xl font-bold mb-2 text-slate-100">Optimizations</h3>
                    <p class="text-slate-400">
                        Get AI-suggested improvements and see side-by-side diffs of original vs optimized code.
                    </p>
                </div>

                <div class="bg-slate-700 rounded-lg p-6 border border-slate-600">
                    <div class="text-4xl mb-4">💾</div>
                    <h3 class="text-xl font-bold mb-2 text-slate-100">History</h3>
                    <p class="text-slate-400">
                        Save and organize all your analyzed snippets for future reference.
                    </p>
                </div>

                <div class="bg-slate-700 rounded-lg p-6 border border-slate-600">
                    <div class="text-4xl mb-4">🤖</div>
                    <h3 class="text-xl font-bold mb-2 text-slate-100">Claude AI</h3>
                    <p class="text-slate-400">
                        Powered by Claude, a state-of-the-art AI model for accurate code understanding.
                    </p>
                </div>

                <div class="bg-slate-700 rounded-lg p-6 border border-slate-600">
                    <div class="text-4xl mb-4">⚡</div>
                    <h3 class="text-xl font-bold mb-2 text-slate-100">Lightning Fast</h3>
                    <p class="text-slate-400">
                        Get instant explanations, analysis, and optimizations in seconds.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg p-12 text-center">
            <h2 class="text-3xl font-bold text-white mb-6">Ready to Master Code Understanding?</h2>
            <p class="text-blue-100 mb-8 text-lg">
                Join developers who are learning faster with AI-powered code explanations.
            </p>
            @auth
                <a href="{{ route('dashboard') }}" class="inline-block bg-white text-purple-600 font-bold py-3 px-8 rounded-lg hover:bg-slate-100 transition transform hover:scale-105">
                    Go to Dashboard
                </a>
            @else
                <a href="{{ route('register') }}" class="inline-block bg-white text-purple-600 font-bold py-3 px-8 rounded-lg hover:bg-slate-100 transition transform hover:scale-105">
                    Sign Up Now - It's Free!
                </a>
            @endauth
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-slate-900 border-t border-slate-700 py-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-slate-400">
            <p>&copy; 2026 AI Code Explainer. Built with ❤️ for developers.</p>
        </div>
    </footer>
</body>
</html>
