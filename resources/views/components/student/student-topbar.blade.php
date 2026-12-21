        <!-- الشريط العلوي -->
        <header class="topbar">
            
            <div class="topbar-date">
                {{ now()->locale('ar')->translatedFormat('l، d F Y') }}
            </div>

            <div class="topbar-user">
                <a href="/notifications" class="notify">الإشعارات <span class="count">2</span></a>
                <div class="avatar">{{ substr($student_info->name, 0, 1) }}</div>
                <div class="user-info">
                    <strong> {{ $student_info->name }}</strong>
                    <small>{{ $student_info->class }} - {{ $student_info->section }}</small>
                </div>
            </div>
        </header>