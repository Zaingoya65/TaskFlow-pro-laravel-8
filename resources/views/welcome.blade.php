
        @extends('layouts.main')
        @section('content')
            <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Streamline Your Workflow</h1>
                <p class="hero-description">
                    TaskFlow Pro helps teams and individuals organize tasks, track progress, 
                    and achieve goals efficiently. Experience premium task management without the complexity.
                </p>
                <div class="hero-actions">
                    <a href="{{route('register')}}" class="btn btn-primary">Get Started</a>
                    <a href="{{route('login')}}" class="btn btn-secondary">Sign In</a>
                </div>
            </div>
            <div class="hero-visual">
                <div class="feature-preview">
                    <div class="preview-card">
                        <h3>Organized Tasks</h3>
                        <p>Keep all your tasks in one place</p>
                    </div>
                    <div class="preview-card">
                        <h3>Team Collaboration</h3>
                        <p>Work together seamlessly</p>
                    </div>
                    <div class="preview-card">
                        <h3>Progress Tracking</h3>
                        <p>Monitor your achievements</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <h2 class="section-title">Why Choose TaskFlow Pro?</h2>
            <div class="features-grid">
                <div class="feature-item">
                    <div class="feature-icon">✓</div>
                    <h3>Simple Interface</h3>
                    <p>Clean, intuitive design that gets you started in minutes without training.</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">✓</div>
                    <h3>Powerful Organization</h3>
                    <p>Organize tasks by projects, priorities, and deadlines with ease.</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">✓</div>
                    <h3>Team Collaboration</h3>
                    <p>Share tasks, assign responsibilities, and track team progress.</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">✓</div>
                    <h3>Anywhere Access</h3>
                    <p>Access your tasks from any device with our responsive design.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="container">
            <h2>Ready to Boost Your Productivity?</h2>
            <p>Join thousands of professionals who use TaskFlow Pro to manage their work efficiently.</p>
            <a href="{{route('register')}}" class="btn btn-primary">Create Your Account</a>
        </div>
    </section>
 @endsection
 