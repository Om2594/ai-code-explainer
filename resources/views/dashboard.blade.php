<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Code Explainer - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/atom-one-dark.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
</head>
<body class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-slate-100">
    <nav class="bg-slate-800 border-b border-slate-700 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent">
                    💻 AI Code Explainer
                </h1>
                <div class="flex items-center gap-4">
                    <span class="text-slate-300">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg transition">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Code Input Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column: Input Form -->
            <div class="lg:col-span-2">
                <div class="bg-slate-800 rounded-lg shadow-xl border border-slate-700 p-6">
                    <h2 class="text-2xl font-bold mb-6 text-blue-400">Submit Code for Analysis</h2>
                    
                    <form id="codeForm" class="space-y-4">
                        @csrf
                        
                        <!-- Title -->
                        <div>
                            <label for="title" class="block text-sm font-medium mb-2">Snippet Title (Optional)</label>
                            <input 
                                type="text" 
                                id="title" 
                                name="title" 
                                placeholder="e.g., Fibonacci Calculator"
                                class="w-full bg-slate-700 border border-slate-600 rounded-lg px-4 py-2 text-slate-100 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                            >
                        </div>

                        <!-- Language Selection -->
                        <div>
                            <label for="language" class="block text-sm font-medium mb-2">Language</label>
                            <select 
                                id="language" 
                                name="language" 
                                required
                                class="w-full bg-slate-700 border border-slate-600 rounded-lg px-4 py-2 text-slate-100 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                            >
                                <option value="">Select a language</option>
                                <option value="python">Python</option>
                                <option value="javascript">JavaScript</option>
                            </select>
                        </div>

                        <!-- Code Input -->
                        <div>
                            <label for="code" class="block text-sm font-medium mb-2">Code</label>
                            <textarea 
                                id="code" 
                                name="code"
                                rows="12"
                                placeholder="Paste your code here..."
                                required
                                class="w-full bg-slate-700 border border-slate-600 rounded-lg px-4 py-2 text-slate-100 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 font-mono text-sm"
                            ></textarea>
                        </div>

                        <!-- Submit Button -->
                        <button 
                            type="submit"
                            class="w-full bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 font-bold py-3 rounded-lg transition transform hover:scale-105"
                        >
                            🚀 Analyze Code
                        </button>
                    </form>
                </div>
            </div>

            <!-- Right Column: Recent Snippets -->
            <div class="bg-slate-800 rounded-lg shadow-xl border border-slate-700 p-6">
                <h3 class="text-xl font-bold mb-4 text-purple-400">Recent Snippets</h3>
                <div id="recentSnippets" class="space-y-3 max-h-96 overflow-y-auto">
                    <p class="text-slate-400 text-center py-8">Loading snippets...</p>
                </div>
            </div>
        </div>

        <!-- Results Section -->
        <div id="resultsSection" class="hidden mt-12">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Explanation -->
                <div class="bg-slate-800 rounded-lg shadow-xl border border-slate-700 p-6">
                    <h3 class="text-xl font-bold mb-4 text-green-400">📝 Explanation</h3>
                    <p id="explanationText" class="text-slate-300 leading-relaxed mb-4"></p>
                    
                    <h4 class="text-lg font-semibold mb-3 text-blue-400">🔍 Key Components</h4>
                    <div id="keyParts" class="space-y-2 text-slate-400 text-sm"></div>
                </div>

                <!-- Complexity Analysis -->
                <div class="bg-slate-800 rounded-lg shadow-xl border border-slate-700 p-6">
                    <h3 class="text-xl font-bold mb-4 text-yellow-400">⏱️ Complexity Analysis</h3>
                    <div id="complexityAnalysis" class="space-y-3 text-slate-300">
                        <div>
                            <span class="font-semibold">Time Complexity:</span>
                            <span id="timeComplexity" class="ml-2 text-yellow-300 font-mono"></span>
                        </div>
                        <div>
                            <span class="font-semibold">Space Complexity:</span>
                            <span id="spaceComplexity" class="ml-2 text-yellow-300 font-mono"></span>
                        </div>
                        <div class="pt-3 border-t border-slate-700">
                            <span class="font-semibold">Details:</span>
                            <p id="complexityExplanation" class="mt-2 text-slate-400 text-sm"></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Original Code -->
            <div class="mt-8 bg-slate-800 rounded-lg shadow-xl border border-slate-700 p-6">
                <h3 class="text-xl font-bold mb-4 text-blue-400">Original Code</h3>
                <pre><code id="originalCode" class="language-python-or-javascript"></code></pre>
            </div>

            <!-- Optimized Code -->
            <div id="optimizedSection" class="mt-8 bg-slate-800 rounded-lg shadow-xl border border-slate-700 p-6">
                <h3 class="text-xl font-bold mb-4 text-green-400">✨ Optimized Code</h3>
                <pre><code id="optimizedCode" class="language-python-or-javascript"></code></pre>
            </div>

            <!-- Diff View -->
            <div id="diffSection" class="mt-8 bg-slate-800 rounded-lg shadow-xl border border-slate-700 p-6">
                <h3 class="text-xl font-bold mb-4 text-purple-400">Diff: Original vs Optimized</h3>
                <div id="diffView" class="text-sm text-slate-300 overflow-x-auto"></div>
            </div>
        </div>
    </div>

    <script>
        const form = document.getElementById('codeForm');
        const resultsSection = document.getElementById('resultsSection');
        const codeInput = document.getElementById('code');
        const languageSelect = document.getElementById('language');
        const API_BASE = '/snippets';

        // Load recent snippets
        async function loadRecentSnippets() {
            try {
                const response = await fetch(API_BASE);
                const data = await response.json();
                const container = document.getElementById('recentSnippets');
                
                if (data.data && data.data.length > 0) {
                    container.innerHTML = data.data.map(snippet => `
                        <div class="bg-slate-700 p-3 rounded cursor-pointer hover:bg-slate-600 transition" onclick="viewSnippet(${snippet.id})">
                            <p class="font-semibold text-slate-100 truncate">${snippet.title || 'Untitled'}</p>
                            <p class="text-xs text-slate-400">${snippet.language} • ${new Date(snippet.created_at).toLocaleDateString()}</p>
                        </div>
                    `).join('');
                } else {
                    container.innerHTML = '<p class="text-slate-400 text-center py-8">No snippets yet</p>';
                }
            } catch (error) {
                console.error('Error loading snippets:', error);
            }
        }

        // Submit form
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const title = document.getElementById('title').value;
            const language = languageSelect.value;
            const code = codeInput.value;

            if (!language || !code) {
                alert('Please fill in all required fields');
                return;
            }

            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '⏳ Analyzing...';

            try {
                const response = await fetch(API_BASE, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    },
                    body: JSON.stringify({ title, language, code }),
                });

                const data = await response.json();

                if (data.success) {
                    displayResults(data.snippet, data.keyParts, language, code);
                    loadRecentSnippets();
                } else {
                    alert('Error: ' + (data.error || 'Something went wrong'));
                }
            } catch (error) {
                alert('Error: ' + error.message);
                console.error(error);
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '🚀 Analyze Code';
            }
        });

        function displayResults(snippet, keyParts, language, originalCode) {
            // Display explanation
            document.getElementById('explanationText').textContent = snippet.explanation;

            // Display key parts
            const keyPartsDiv = document.getElementById('keyParts');
            let keyPartsHTML = '';
            if (keyParts) {
                if (keyParts.functions && keyParts.functions.length) {
                    keyPartsHTML += `<p><strong>Functions:</strong> ${keyParts.functions.join(', ')}</p>`;
                }
                if (keyParts.classes && keyParts.classes.length) {
                    keyPartsHTML += `<p><strong>Classes:</strong> ${keyParts.classes.join(', ')}</p>`;
                }
                if (keyParts.imports && keyParts.imports.length) {
                    keyPartsHTML += `<p><strong>Imports:</strong> ${keyParts.imports.join(', ')}</p>`;
                }
            }
            keyPartsDiv.innerHTML = keyPartsHTML || '<p class="text-slate-500">No key components detected</p>';

            // Display complexity
            if (snippet.complexity_analysis) {
                document.getElementById('timeComplexity').textContent = snippet.complexity_analysis.time || 'Unknown';
                document.getElementById('spaceComplexity').textContent = snippet.complexity_analysis.space || 'Unknown';
                document.getElementById('complexityExplanation').textContent = snippet.complexity_analysis.explanation || '';
            }

            // Display original code
            const originalCodeElement = document.getElementById('originalCode');
            originalCodeElement.textContent = originalCode;
            originalCodeElement.className = `language-${language}`;

            // Display optimized code
            if (snippet.optimized_code) {
                const optimizedCodeElement = document.getElementById('optimizedCode');
                optimizedCodeElement.textContent = snippet.optimized_code;
                optimizedCodeElement.className = `language-${language}`;
            }

            // Highlight code blocks
            document.querySelectorAll('pre code').forEach(block => {
                hljs.highlightElement(block);
            });

            // Scroll to results
            resultsSection.classList.remove('hidden');
            resultsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        async function viewSnippet(id) {
            try {
                const response = await fetch(`${API_BASE}/${id}`);
                const data = await response.json();
                const snippet = data.snippet;
                
                displayResults(snippet, {}, snippet.language, snippet.code);
                
                // Display diff if available
                if (data.diff) {
                    document.getElementById('diffSection').classList.remove('hidden');
                    document.getElementById('diffView').innerHTML = data.diff;
                }
            } catch (error) {
                alert('Error loading snippet: ' + error.message);
            }
        }

        // Load recent snippets on page load
        loadRecentSnippets();
    </script>
</body>
</html>
