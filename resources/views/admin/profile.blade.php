<x-admin-layout>

    <div class="space-y-6 max-w-3xl">

        {{-- Header --}}
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-slate-400 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-indigo-500">Admin</a>
                <span>/</span>
                <span class="text-indigo-600 dark:text-indigo-400">Profile</span>
            </div>
            <h1 class="text-2xl font-black font-heading text-slate-900 dark:text-white">Admin Profile & Security</h1>
            <p class="text-xs text-slate-400 mt-0.5">Manage your administrator credentials, preferences, and security settings.</p>
        </div>

        {{-- Profile Card --}}
        <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 shadow-xs p-6 sm:p-8">
            <div class="flex items-start gap-6 flex-col sm:flex-row">
                <div class="relative shrink-0">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=200&auto=format&fit=crop&q=80"
                         alt="Admin Avatar"
                         class="w-24 h-24 rounded-2xl object-cover ring-4 ring-indigo-500/20"/>
                    <span class="absolute bottom-1 right-1 w-4 h-4 rounded-full bg-emerald-500 ring-2 ring-white dark:ring-slate-900"></span>
                </div>
                <div class="flex-1">
                    <div class="flex items-start justify-between gap-4 flex-wrap">
                        <div>
                            <h2 class="text-xl font-black text-slate-900 dark:text-white">{{ Auth::user()->name ?? 'Super Administrator' }}</h2>
                            <p class="text-sm text-slate-400 mt-0.5">{{ Auth::user()->email ?? 'admin@shopverse.com' }}</p>
                            <div class="flex items-center gap-2 mt-2">
                                <span class="px-2.5 py-1 rounded-lg bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 text-xs font-extrabold uppercase tracking-wider">Super Admin</span>
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-xs font-bold">● Online</span>
                            </div>
                        </div>
                        <button class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs uppercase tracking-wider transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            Edit Profile
                        </button>
                    </div>
                    <div class="grid grid-cols-3 gap-4 mt-6 pt-6 border-t border-slate-100 dark:border-slate-800">
                        <div class="text-center">
                            <span class="text-xl font-black text-slate-900 dark:text-white">4800</span>
                            <p class="text-[11px] text-slate-400 mt-0.5 font-semibold">Vendors Managed</p>
                        </div>
                        <div class="text-center">
                            <span class="text-xl font-black text-slate-900 dark:text-white">1,24800</span>
                            <p class="text-[11px] text-slate-400 mt-0.5 font-semibold">Products Approved</p>
                        </div>
                        <div class="text-center">
                            <span class="text-xl font-black text-slate-900 dark:text-white">28400</span>
                            <p class="text-[11px] text-slate-400 mt-0.5 font-semibold">Actions Logged</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Security Settings --}}
        <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 shadow-xs p-6 sm:p-8">
            <h3 class="text-base font-black text-slate-900 dark:text-white mb-6">Security Settings</h3>
            <div class="space-y-4">
                @foreach([
                    ['Two-Factor Authentication','Adds an extra layer of security to your admin account.','Enabled','bg-emerald-500/10 text-emerald-600 dark:text-emerald-400'],
                    ['Session Timeout','Auto-logout after period of inactivity.','30 minutes','bg-indigo-500/10 text-indigo-600 dark:text-indigo-400'],
                    ['Login Notifications','Email alerts on new admin session logins.','Active','bg-emerald-500/10 text-emerald-600 dark:text-emerald-400'],
                    ['API Access Tokens','Personal tokens for platform API integrations.','2 Active Tokens','bg-amber-500/10 text-amber-600 dark:text-amber-400'],
                ] as [$title, $desc, $badge, $badgeClass])
                <div class="flex items-center justify-between p-4 rounded-2xl bg-slate-50/70 dark:bg-slate-800/40 hover:bg-slate-100/70 dark:hover:bg-slate-800/60 transition">
                    <div>
                        <p class="text-sm font-bold text-slate-800 dark:text-slate-200">{{ $title }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $desc }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $badgeClass }}">{{ $badge }}</span>
                        <button class="p-1.5 rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-white dark:hover:bg-slate-700 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Change Password --}}
        <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 shadow-xs p-6 sm:p-8">
            <h3 class="text-base font-black text-slate-900 dark:text-white mb-6">Change Password</h3>
            <form class="space-y-4 text-xs">
                @foreach([['Current Password','Enter your current password'],['New Password','Minimum 12 characters'],['Confirm New Password','Must match new password']] as [$label, $placeholder])
                <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">{{ $label }}</label>
                    <input type="password" placeholder="{{ $placeholder }}" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-indigo-500 focus:outline-none text-slate-900 dark:text-white">
                </div>
                @endforeach
                <div class="flex justify-end pt-2">
                    <button type="button" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold uppercase tracking-wider text-xs shadow-md transition">Update Password</button>
                </div>
            </form>
        </div>

    </div>

</x-admin-layout>
