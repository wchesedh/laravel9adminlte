@extends('layouts.welcome')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                @if(Auth::check() && (Auth::user()->hasAnyRoles('admin') || Auth::user()->can('root-dev', '')))
                    <!-- Admin Editable Hero -->
                    <div class="editable-content" data-section="hero">
                        <h1 class="hero-title" contenteditable="true" data-field="title">
                            <i class="fas fa-compass"></i> Welcome to Our Lodge
                        </h1>
                        <p class="hero-subtitle" contenteditable="true" data-field="subtitle">
                            A place of brotherhood, wisdom, and moral enlightenment
                        </p>
                        <div class="admin-controls">
                            <button class="btn btn-sm btn-masonic" onclick="saveSection('hero')">
                                <i class="fas fa-save"></i> Save Hero
                            </button>
                        </div>
                    </div>
                @else
                    <!-- Public View Hero -->
                    <h1 class="hero-title">
                        <i class="fas fa-compass"></i> Welcome to Our Lodge
                    </h1>
                    <p class="hero-subtitle">
                        A place of brotherhood, wisdom, and moral enlightenment
                    </p>
                @endif
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                    @if(Auth::check())
                        @if(Auth::user()->hasAnyRoles('admin') || Auth::user()->can('root-dev', ''))
                            <a href="{{ route('home') }}" class="btn btn-masonic btn-lg">
                                <i class="fas fa-tachometer-alt"></i> Admin Dashboard
                            </a>
                            <a href="{{ route('config') }}" class="btn btn-masonic btn-lg">
                                <i class="fas fa-cog"></i> System Settings
                            </a>
                        @else
                            <a href="{{ route('home') }}" class="btn btn-masonic btn-lg">
                                <i class="fas fa-tachometer-alt"></i> Go to Dashboard
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-masonic btn-lg">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-masonic btn-lg">
                            <i class="fas fa-user-plus"></i> Register
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

@if(Auth::check() && (Auth::user()->hasAnyRoles('admin') || Auth::user()->can('root-dev', '')))
<!-- Admin Welcome Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center mb-5">
                <h2 class="card-title">
                    <i class="fas fa-crown"></i> Welcome, Administrator
                </h2>
                <p class="text-light">You have full access to manage the lodge system</p>
            </div>
        </div>
        
        <!-- Admin Quick Stats -->
        <div class="row mb-5">
            <div class="col-md-3 mb-4">
                <div class="masonic-card text-center h-100">
                    <div class="masonic-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="card-title">{{ \App\Models\User::count() }}</h3>
                    <p class="text-light">Total Members</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="masonic-card text-center h-100">
                    <div class="masonic-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <h3 class="card-title">{{ \App\Models\Role::count() }}</h3>
                    <p class="text-light">User Roles</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="masonic-card text-center h-100">
                    <div class="masonic-icon">
                        <i class="fas fa-key"></i>
                    </div>
                    <h3 class="card-title">{{ \App\Models\Permission::count() }}</h3>
                    <p class="text-light">Permissions</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="masonic-card text-center h-100">
                    <div class="masonic-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h3 class="card-title">{{ \App\Models\User::where('created_at', '>=', now()->subDays(30))->count() }}</h3>
                    <p class="text-light">New This Month</p>
                </div>
            </div>
        </div>

        <!-- Admin Quick Actions -->
        <div class="row">
            <div class="col-lg-12 text-center mb-5">
                <h2 class="card-title">Quick Administration</h2>
                <p class="text-light">Manage your lodge system efficiently</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="masonic-card text-center h-100">
                    <div class="masonic-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h5 class="card-title">Manage Users</h5>
                    <p class="text-light">Add, edit, and manage lodge members</p>
                    <a href="{{ route('user') }}" class="btn btn-masonic">Manage Users</a>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="masonic-card text-center h-100">
                    <div class="masonic-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <h5 class="card-title">Manage Roles</h5>
                    <p class="text-light">Configure user roles and permissions</p>
                    <a href="{{ route('role') }}" class="btn btn-masonic">Manage Roles</a>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="masonic-card text-center h-100">
                    <div class="masonic-icon">
                        <i class="fas fa-cog"></i>
                    </div>
                    <h5 class="card-title">System Settings</h5>
                    <p class="text-light">Configure application settings</p>
                    <a href="{{ route('config') }}" class="btn btn-masonic">Settings</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Admin System Status -->
<section class="py-5" style="background: rgba(212, 175, 55, 0.05);">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center mb-5">
                <h2 class="card-title">System Status</h2>
                <p class="text-light">Monitor your lodge management system</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="masonic-card">
                    <h4 class="card-title">
                        <i class="fas fa-server"></i> System Information
                    </h4>
                    <div class="row">
                        <div class="col-6">
                            <p class="text-light"><strong>Laravel Version:</strong><br>{{ app()->version() }}</p>
                        </div>
                        <div class="col-6">
                            <p class="text-light"><strong>PHP Version:</strong><br>{{ phpversion() }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <p class="text-light"><strong>Database:</strong><br>Connected</p>
                        </div>
                        <div class="col-6">
                            <p class="text-light"><strong>Environment:</strong><br>{{ config('app.env') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="masonic-card">
                    <h4 class="card-title">
                        <i class="fas fa-chart-line"></i> Recent Activity
                    </h4>
                    <div class="activity-list">
                        <div class="activity-item">
                            <i class="fas fa-user-plus text-success"></i>
                            <span class="text-light">New member registered</span>
                            <small class="text-muted">2 hours ago</small>
                        </div>
                        <div class="activity-item">
                            <i class="fas fa-cog text-info"></i>
                            <span class="text-light">System settings updated</span>
                            <small class="text-muted">1 day ago</small>
                        </div>
                        <div class="activity-item">
                            <i class="fas fa-user-edit text-warning"></i>
                            <span class="text-light">User profile modified</span>
                            <small class="text-muted">3 days ago</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@else
<!-- Public Welcome Content -->
<!-- Masonic Principles Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center mb-5">
                <h2 class="card-title">The Three Great Principles</h2>
                <p class="text-light">The foundation upon which our fraternity is built</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="masonic-card text-center h-100">
                    <div class="masonic-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h4 class="card-title">Brotherly Love</h4>
                    <p class="text-light">The practice of mutual respect, understanding, and support among all members of our fraternity.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="masonic-card text-center h-100">
                    <div class="masonic-icon">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <h4 class="card-title">Relief</h4>
                    <p class="text-light">Providing assistance and support to those in need, both within our fraternity and in the community.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="masonic-card text-center h-100">
                    <div class="masonic-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h4 class="card-title">Truth</h4>
                    <p class="text-light">The pursuit of knowledge, wisdom, and moral enlightenment through study and reflection.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Lodge Information Section -->
<section class="py-5" style="background: rgba(212, 175, 55, 0.05);">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="masonic-card">
                    <h3 class="card-title">
                        <i class="fas fa-landmark"></i> About Our Lodge
                    </h3>
                    <p class="text-light">
                        Our lodge is dedicated to the principles of Freemasonry, fostering brotherhood, 
                        promoting moral and spiritual development, and contributing to the betterment of society 
                        through charitable works and community service.
                    </p>
                    <p class="text-light">
                        We welcome men of good character who seek to improve themselves and their communities 
                        through the timeless teachings of our fraternity.
                    </p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="masonic-card">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-alt"></i> Meeting Information
                    </h3>
                    <div class="row">
                        <div class="col-md-6">
                            <h5 style="color: var(--masonic-gold);">Regular Meetings</h5>
                            <p class="text-light">First Tuesday of each month<br>7:00 PM</p>
                        </div>
                        <div class="col-md-6">
                            <h5 style="color: var(--masonic-gold);">Location</h5>
                            <p class="text-light">Lodge Hall<br>123 Masonic Street</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Actions Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center mb-5">
                <h2 class="card-title">Quick Actions</h2>
                <p class="text-light">Access important lodge resources and information</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="masonic-card text-center h-100">
                    <div class="masonic-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <h5 class="card-title">Lodge History</h5>
                    <p class="text-light">Learn about our rich heritage and traditions</p>
                    <a href="#" class="btn btn-masonic">Learn More</a>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="masonic-card text-center h-100">
                    <div class="masonic-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h5 class="card-title">Education</h5>
                    <p class="text-light">Masonic education and learning resources</p>
                    <a href="#" class="btn btn-masonic">Explore</a>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="masonic-card text-center h-100">
                    <div class="masonic-icon">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <h5 class="card-title">Charity</h5>
                    <p class="text-light">Our charitable works and community service</p>
                    <a href="#" class="btn btn-masonic">Discover</a>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="masonic-card text-center h-100">
                    <div class="masonic-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h5 class="card-title">Contact</h5>
                    <p class="text-light">Get in touch with lodge officers</p>
                    <a href="#" class="btn btn-masonic">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Masonic Education Section -->
<section class="py-5" style="background: rgba(212, 175, 55, 0.05);">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="card-title">Masonic Education</h2>
                <p class="text-light mb-5">
                    Freemasonry is a system of morality, veiled in allegory and illustrated by symbols. 
                    Our educational programs help members understand the deeper meanings and lessons of our craft.
                </p>
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="masonic-card text-center h-100">
                            <div class="masonic-icon">
                                <i class="fas fa-gavel"></i>
                            </div>
                            <h5 class="card-title">Symbolism</h5>
                            <p class="text-light">Understanding the symbols and allegories of Freemasonry</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="masonic-card text-center h-100">
                            <div class="masonic-icon">
                                <i class="fas fa-history"></i>
                            </div>
                            <h5 class="card-title">History</h5>
                            <p class="text-light">The rich history and traditions of our fraternity</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="masonic-card text-center h-100">
                            <div class="masonic-icon">
                                <i class="fas fa-balance-scale"></i>
                            </div>
                            <h5 class="card-title">Philosophy</h5>
                            <p class="text-light">The moral and philosophical teachings of Freemasonry</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Upcoming Events Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center mb-5">
                <h2 class="card-title">Upcoming Events</h2>
                <p class="text-light">Join us for these special occasions</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="masonic-card">
                    <h4 class="card-title">
                        <i class="fas fa-calendar-day"></i> Installation of Officers
                    </h4>
                    <p class="text-light">
                        <strong>Date:</strong> December 15, 2024<br>
                        <strong>Time:</strong> 6:00 PM<br>
                        <strong>Location:</strong> Lodge Hall
                    </p>
                    <p class="text-light">
                        Join us for the annual installation of lodge officers and the celebration of our fraternal bonds.
                    </p>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="masonic-card">
                    <h4 class="card-title">
                        <i class="fas fa-graduation-cap"></i> Masonic Education Night
                    </h4>
                    <p class="text-light">
                        <strong>Date:</strong> January 8, 2025<br>
                        <strong>Time:</strong> 7:30 PM<br>
                        <strong>Topic:</strong> The Three Great Lights
                    </p>
                    <p class="text-light">
                        An evening of learning and discussion about the fundamental principles of our craft.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Masonic Quotes Section -->
<section class="py-5" style="background: rgba(212, 175, 55, 0.05);">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h2 class="card-title text-center mb-5">Masonic Wisdom</h2>
                <div class="quote-section">
                    <p class="text-light mb-3">
                        "Freemasonry is a beautiful system of morality, veiled in allegory and illustrated by symbols."
                    </p>
                    <small class="text-muted">— Albert Mackey</small>
                </div>
                <div class="quote-section">
                    <p class="text-light mb-3">
                        "The greatest glory in living lies not in never falling, but in rising every time we fall."
                    </p>
                    <small class="text-muted">— Nelson Mandela</small>
                </div>
                <div class="quote-section">
                    <p class="text-light mb-3">
                        "To be a Freemason is to be a better man, a better citizen, and a better member of society."
                    </p>
                    <small class="text-muted">— Unknown</small>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- Admin Content Management Scripts -->
@if(Auth::check() && (Auth::user()->hasAnyRoles('admin') || Auth::user()->can('root-dev', '')))
<script>
// Load saved content when page loads
document.addEventListener('DOMContentLoaded', function() {
    loadSavedContent();
});

function loadSavedContent() {
    const sections = ['hero', 'principles', 'about', 'events'];
    
    sections.forEach(section => {
        fetch(`/admin/get-content/${section}`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.content) {
                    applySavedContent(section, data.content);
                }
            })
            .catch(error => console.log('No saved content for section:', section));
    });
}

function applySavedContent(section, content) {
    const sectionElement = document.querySelector(`[data-section="${section}"]`);
    if (!sectionElement) return;
    
    Object.keys(content).forEach(field => {
        const element = sectionElement.querySelector(`[data-field="${field}"]`);
        if (element) {
            element.innerHTML = content[field];
        }
    });
}

function saveSection(section) {
    const sectionElement = document.querySelector(`[data-section="${section}"]`);
    const data = {};
    
    // Collect all editable content
    sectionElement.querySelectorAll('[contenteditable="true"]').forEach(element => {
        const field = element.getAttribute('data-field');
        data[field] = element.innerHTML;
    });
    
    // Send to server
    fetch('/admin/save-content', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            section: section,
            data: data
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Content saved successfully!', 'success');
        } else {
            showNotification('Error saving content', 'error');
        }
    })
    .catch(error => {
        showNotification('Error saving content', 'error');
    });
}

function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <i class="fas fa-${type === 'success' ? 'check' : 'exclamation-triangle'}"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Add visual feedback for editable content
document.addEventListener('DOMContentLoaded', function() {
    const editableElements = document.querySelectorAll('[contenteditable="true"]');
    
    editableElements.forEach(element => {
        element.addEventListener('focus', function() {
            this.style.outline = '2px solid var(--masonic-gold)';
            this.style.backgroundColor = 'rgba(212, 175, 55, 0.1)';
        });
        
        element.addEventListener('blur', function() {
            this.style.outline = 'none';
            this.style.backgroundColor = 'transparent';
        });
    });
});
</script>

<style>
.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
    padding: 15px 20px;
    border-radius: 5px;
    color: white;
    font-weight: bold;
    animation: slideIn 0.3s ease;
}

.notification-success {
    background: linear-gradient(45deg, #28a745, #20c997);
}

.notification-error {
    background: linear-gradient(45deg, #dc3545, #e74c3c);
}

.notification-content {
    display: flex;
    align-items: center;
    gap: 10px;
}

@keyframes slideIn {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

[contenteditable="true"] {
    transition: all 0.3s ease;
    border-radius: 5px;
    padding: 5px;
}

[contenteditable="true"]:hover {
    background-color: rgba(212, 175, 55, 0.05);
}

.admin-controls {
    margin-top: 15px;
    text-align: center;
}

.admin-controls .btn {
    margin: 0 5px;
}
</style>
@endif
@endsection 