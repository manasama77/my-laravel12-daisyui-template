<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DaisyUI 5.3.8 + FluxUI Demo - Laravel 12</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-base-200">

    <!-- Navbar with Theme Switcher -->
    <div class="navbar bg-base-100 shadow-lg">
        <div class="flex-1">
            <a class="btn btn-ghost text-xl">🎨 DaisyUI 5.3.8 Demo</a>
        </div>
        <div class="flex-none gap-2">
            <div class="form-control">
                <select class="select select-bordered select-sm" id="theme-select" onchange="switchTheme(this.value)">
                    <option value="light">☀️ Light</option>
                    <option value="dark">🌙 Dark</option>
                    <option value="cupcake">🧁 Cupcake</option>
                    <option value="bumblebee">🐝 Bumblebee</option>
                    <option value="emerald">💚 Emerald</option>
                    <option value="corporate">🏢 Corporate</option>
                    <option value="synthwave">🌆 Synthwave</option>
                    <option value="retro">📼 Retro</option>
                    <option value="cyberpunk">🤖 Cyberpunk</option>
                    <option value="valentine">💝 Valentine</option>
                    <option value="halloween">🎃 Halloween</option>
                    <option value="garden">🌺 Garden</option>
                    <option value="forest">🌲 Forest</option>
                    <option value="aqua">🌊 Aqua</option>
                    <option value="lofi">📻 Lofi</option>
                    <option value="pastel">🎨 Pastel</option>
                    <option value="fantasy">🦄 Fantasy</option>
                    <option value="wireframe">📐 Wireframe</option>
                    <option value="black">⚫ Black</option>
                    <option value="luxury">💎 Luxury</option>
                    <option value="dracula">🧛 Dracula</option>
                    <option value="cmyk">🖨️ CMYK</option>
                    <option value="autumn">🍂 Autumn</option>
                    <option value="business">💼 Business</option>
                    <option value="acid">🧪 Acid</option>
                    <option value="lemonade">🍋 Lemonade</option>
                    <option value="night">🌃 Night</option>
                    <option value="coffee">☕ Coffee</option>
                    <option value="winter">❄️ Winter</option>
                    <option value="dim">🔅 Dim</option>
                    <option value="nord">🇳🇴 Nord</option>
                    <option value="sunset">🌅 Sunset</option>
                </select>
            </div>
            <div class="dropdown dropdown-end">
                <div tabindex="0" role="button" class="btn btn-ghost btn-circle avatar">
                    <div class="w-10 rounded-full">
                        <img alt="Avatar" src="https://ui-avatars.com/api/?name=Laravel+User&background=random" />
                    </div>
                </div>
                <ul tabindex="0" class="mt-3 z-1 p-2 shadow menu menu-sm dropdown-content bg-base-100 rounded-box w-52">
                    <li><a>Profile</a></li>
                    <li><a>Settings</a></li>
                    <li><a>Logout</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container mx-auto p-6">

        <!-- Hero Section -->
        <div class="hero bg-base-100 rounded-box shadow-xl mb-6">
            <div class="hero-content text-center py-12">
                <div class="max-w-md">
                    <h1 class="text-5xl font-bold">DaisyUI 5.3.8</h1>
                    <p class="py-6">
                        Successfully integrated with Tailwind CSS 4.1 and FluxUI in Laravel 12!
                        <span class="badge badge-primary badge-lg ml-2">v5.3.8</span>
                    </p>
                    <button class="btn btn-primary">Get Started</button>
                    <button class="btn btn-outline ml-2">Learn More</button>
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="stats stats-vertical lg:stats-horizontal shadow w-full mb-6">
            <div class="stat">
                <div class="stat-figure text-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block w-8 h-8 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                </div>
                <div class="stat-title">Components</div>
                <div class="stat-value text-primary">50+</div>
                <div class="stat-desc">Ready to use components</div>
            </div>

            <div class="stat">
                <div class="stat-figure text-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block w-8 h-8 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <div class="stat-title">Themes</div>
                <div class="stat-value text-secondary">33</div>
                <div class="stat-desc">Beautiful themes available</div>
            </div>

            <div class="stat">
                <div class="stat-figure text-accent">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block w-8 h-8 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                </div>
                <div class="stat-title">Customizable</div>
                <div class="stat-value text-accent">100%</div>
                <div class="stat-desc">Full CSS customization</div>
            </div>
        </div>

        <!-- Tabs Demo -->
        <div class="card bg-base-100 shadow-xl mb-6">
            <div class="card-body">
                <h2 class="card-title">Component Showcase</h2>

                <div role="tablist" class="tabs tabs-lifted">
                    <input type="radio" name="my_tabs" role="tab" class="tab" aria-label="Buttons" checked />
                    <div role="tabpanel" class="tab-content bg-base-100 border-base-300 rounded-box p-6">
                        <h3 class="text-lg font-bold mb-4">Button Variations</h3>
                        <div class="flex flex-wrap gap-2">
                            <button class="btn">Default</button>
                            <button class="btn btn-primary">Primary</button>
                            <button class="btn btn-secondary">Secondary</button>
                            <button class="btn btn-accent">Accent</button>
                            <button class="btn btn-info">Info</button>
                            <button class="btn btn-success">Success</button>
                            <button class="btn btn-warning">Warning</button>
                            <button class="btn btn-error">Error</button>
                        </div>
                        <div class="divider"></div>
                        <div class="flex flex-wrap gap-2">
                            <button class="btn btn-outline">Outline</button>
                            <button class="btn btn-outline btn-primary">Primary</button>
                            <button class="btn btn-outline btn-secondary">Secondary</button>
                            <button class="btn btn-outline btn-accent">Accent</button>
                        </div>
                        <div class="divider"></div>
                        <div class="flex flex-wrap gap-2">
                            <button class="btn btn-xs">Tiny</button>
                            <button class="btn btn-sm">Small</button>
                            <button class="btn">Normal</button>
                            <button class="btn btn-lg">Large</button>
                        </div>
                    </div>

                    <input type="radio" name="my_tabs" role="tab" class="tab" aria-label="Alerts" />
                    <div role="tabpanel" class="tab-content bg-base-100 border-base-300 rounded-box p-6">
                        <h3 class="text-lg font-bold mb-4">Alert Types</h3>
                        <div class="space-y-4">
                            <div role="alert" class="alert alert-info">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span>Information: This is an info alert!</span>
                            </div>
                            <div role="alert" class="alert alert-success">
                                <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                <span>Success: Your operation completed successfully!</span>
                            </div>
                            <div role="alert" class="alert alert-warning">
                                <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                <span>Warning: Please review your settings!</span>
                            </div>
                            <div role="alert" class="alert alert-error">
                                <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                <span>Error: Something went wrong!</span>
                            </div>
                        </div>
                    </div>

                    <input type="radio" name="my_tabs" role="tab" class="tab" aria-label="Forms" />
                    <div role="tabpanel" class="tab-content bg-base-100 border-base-300 rounded-box p-6">
                        <h3 class="text-lg font-bold mb-4">Form Elements</h3>
                        <div class="space-y-4">
                            <label class="form-control w-full">
                                <div class="label">
                                    <span class="label-text">What is your name?</span>
                                    <span class="label-text-alt">Required</span>
                                </div>
                                <input type="text" placeholder="Type here" class="input input-bordered w-full" />
                                <div class="label">
                                    <span class="label-text-alt">Alt label</span>
                                </div>
                            </label>

                            <label class="form-control w-full">
                                <div class="label">
                                    <span class="label-text">Pick a category</span>
                                </div>
                                <select class="select select-bordered">
                                    <option disabled selected>Pick one</option>
                                    <option>Laravel</option>
                                    <option>Vue.js</option>
                                    <option>React</option>
                                    <option>Tailwind CSS</option>
                                </select>
                            </label>

                            <label class="form-control">
                                <div class="label">
                                    <span class="label-text">Your bio</span>
                                </div>
                                <textarea class="textarea textarea-bordered h-24" placeholder="Tell us about yourself"></textarea>
                            </label>

                            <div class="form-control">
                                <label class="label cursor-pointer">
                                    <span class="label-text">Remember me</span>
                                    <input type="checkbox" class="checkbox" />
                                </label>
                            </div>

                            <div class="form-control">
                                <label class="label cursor-pointer">
                                    <span class="label-text">Enable notifications</span>
                                    <input type="checkbox" class="toggle toggle-primary" checked />
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
            <div class="card bg-base-100 shadow-xl">
                <figure class="px-10 pt-10">
                    <div class="avatar">
                        <div class="w-24 rounded-xl">
                            <img src="https://ui-avatars.com/api/?name=DaisyUI&background=random" />
                        </div>
                    </div>
                </figure>
                <div class="card-body items-center text-center">
                    <h2 class="card-title">DaisyUI</h2>
                    <p>Most popular component library for Tailwind CSS</p>
                    <div class="card-actions">
                        <button class="btn btn-primary btn-sm">Learn More</button>
                    </div>
                </div>
            </div>

            <div class="card bg-base-100 shadow-xl">
                <figure class="px-10 pt-10">
                    <div class="avatar">
                        <div class="w-24 rounded-xl">
                            <img src="https://ui-avatars.com/api/?name=Tailwind&background=06b6d4" />
                        </div>
                    </div>
                </figure>
                <div class="card-body items-center text-center">
                    <h2 class="card-title">Tailwind CSS</h2>
                    <p>Utility-first CSS framework v4.1</p>
                    <div class="card-actions">
                        <button class="btn btn-secondary btn-sm">Explore</button>
                    </div>
                </div>
            </div>

            <div class="card bg-base-100 shadow-xl">
                <figure class="px-10 pt-10">
                    <div class="avatar">
                        <div class="w-24 rounded-xl">
                            <img src="https://ui-avatars.com/api/?name=Laravel&background=ff2d20" />
                        </div>
                    </div>
                </figure>
                <div class="card-body items-center text-center">
                    <h2 class="card-title">Laravel 12</h2>
                    <p>The PHP Framework for Web Artisans</p>
                    <div class="card-actions">
                        <button class="btn btn-accent btn-sm">Discover</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Badge Examples -->
        <div class="card bg-base-100 shadow-xl mb-6">
            <div class="card-body">
                <h2 class="card-title">Badges & Indicators</h2>
                <div class="flex flex-wrap gap-2">
                    <div class="badge">default</div>
                    <div class="badge badge-neutral">neutral</div>
                    <div class="badge badge-primary">primary</div>
                    <div class="badge badge-secondary">secondary</div>
                    <div class="badge badge-accent">accent</div>
                    <div class="badge badge-info">info</div>
                    <div class="badge badge-success">success</div>
                    <div class="badge badge-warning">warning</div>
                    <div class="badge badge-error">error</div>
                </div>
                <div class="divider"></div>
                <div class="flex flex-wrap gap-2">
                    <div class="badge badge-outline">default</div>
                    <div class="badge badge-primary badge-outline">primary</div>
                    <div class="badge badge-secondary badge-outline">secondary</div>
                    <div class="badge badge-accent badge-outline">accent</div>
                </div>
            </div>
        </div>

        <!-- Progress & Loading -->
        <div class="card bg-base-100 shadow-xl mb-6">
            <div class="card-body">
                <h2 class="card-title">Progress & Loading States</h2>
                <div class="space-y-4">
                    <progress class="progress progress-primary w-full" value="0" max="100"></progress>
                    <progress class="progress progress-secondary w-full" value="30" max="100"></progress>
                    <progress class="progress progress-accent w-full" value="50" max="100"></progress>
                    <progress class="progress progress-info w-full" value="70" max="100"></progress>
                    <progress class="progress progress-success w-full" value="100" max="100"></progress>
                </div>
                <div class="divider"></div>
                <div class="flex gap-4 items-center">
                    <span class="loading loading-spinner loading-xs"></span>
                    <span class="loading loading-spinner loading-sm"></span>
                    <span class="loading loading-spinner loading-md"></span>
                    <span class="loading loading-spinner loading-lg"></span>
                </div>
            </div>
        </div>

        <!-- Modal Demo -->
        <div class="card bg-base-100 shadow-xl mb-6">
            <div class="card-body">
                <h2 class="card-title">Modal Example</h2>
                <p>Click the button to open a modal dialog</p>
                <div class="card-actions justify-end">
                    <button class="btn btn-primary" onclick="my_modal_1.showModal()">Open Modal</button>
                </div>
            </div>
        </div>

        <dialog id="my_modal_1" class="modal">
            <div class="modal-box">
                <h3 class="font-bold text-lg">Hello from DaisyUI!</h3>
                <p class="py-4">This is a modal dialog built with DaisyUI components. Press ESC key or click the button below to close</p>
                <div class="modal-action">
                    <form method="dialog">
                        <button class="btn">Close</button>
                        <button class="btn btn-primary ml-2">Confirm</button>
                    </form>
                </div>
            </div>
        </dialog>

        <!-- Footer Info -->
        <div class="alert shadow-lg">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-info shrink-0 w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <div>
                <h3 class="font-bold">Integration Complete!</h3>
                <div class="text-xs">DaisyUI 5.3.8 + Tailwind CSS 4.1 + FluxUI working together perfectly</div>
            </div>
            <button class="btn btn-sm btn-primary">See Docs</button>
        </div>

    </div>

    <!-- Footer -->
    <footer class="footer footer-center p-10 bg-base-100 text-base-content rounded mt-6">
        <nav class="grid grid-flow-col gap-4">
            <a class="link link-hover">About</a>
            <a class="link link-hover">Contact</a>
            <a class="link link-hover">Documentation</a>
            <a class="link link-hover">GitHub</a>
        </nav>
        <nav>
            <div class="grid grid-flow-col gap-4">
                <a><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="fill-current"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"></path></svg></a>
                <a><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="fill-current"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"></path></svg></a>
                <a><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="fill-current"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"></path></svg></a>
            </div>
        </nav>
        <aside>
            <p>Copyright © 2025 - Laravel 12 with DaisyUI 5.3.8</p>
        </aside>
    </footer>

    <script>
        function switchTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            localStorage.setItem('theme', theme);
        }

        // Load saved theme
        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
            document.getElementById('theme-select').value = savedTheme;
        });
    </script>
</body>
</html>
