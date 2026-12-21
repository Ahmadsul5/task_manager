        <!-- الشريط العلوي -->
        <header class="topbar">
            <form action="" method="get" class="search">
                <input type="search" name="q" placeholder="ابحث عن طالب بالاسم أو الرقم">
                <button type="submit">بحث</button>
            </form>

            <div class="topbar-user">
                <a href="/notifications" class="notify">الإشعارات <span class="count">3</span></a>
                <div class="avatar">{{ substr($admin->name, 0, 1) }}</div>
                <div class="user-info">
                    <strong>{{ $admin->name }}</strong>
                    <small>مدير النظام</small>
                </div>
            </div>
        </header>
