@php
    $isAr = app()->getLocale() === 'ar';
    $t = fn (string $ar, string $en) => $isAr ? $ar : $en;
    $langSwitch = \App\Support\SiteNav::languageSwitch();
    $linkClass = fn (string ...$patterns) => request()->is(...$patterns) ? 'text-[#0071e3] font-semibold' : 'text-[#1d1d1f]/70 hover:text-[#0071e3]';
@endphp
<header class="sticky top-0 z-50 w-full bg-white/90 backdrop-blur-md border-b border-black/5">
    <div class="site-shell flex items-center justify-between gap-4 px-4 sm:px-8 h-16">

        <a href="/" class="flex items-center gap-2.5 shrink-0 focus:outline-none" title="Musoftware">
            <svg class="w-6 h-6 fill-[#0071e3]" viewBox="0 0 307 307" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M 48 54 L 48 223 L 51 226 L 52 226 L 54 228 L 55 228 L 57 230 L 58 230 L 60 232 L 61 232 L 63 234 L 64 234 L 66 236 L 67 236 L 69 238 L 70 238 L 72 240 L 73 240 L 75 242 L 76 242 L 78 244 L 79 244 L 81 246 L 82 246 L 84 248 L 91 252 L 94 255 L 97 256 L 99 258 L 100 258 L 102 260 L 103 260 L 105 262 L 106 262 L 108 264 L 109 264 L 132 280 L 135 281 L 141 286 L 144 287 L 146 289 L 153 293 L 155 291 L 158 290 L 161 287 L 162 287 L 164 285 L 165 285 L 167 283 L 168 283 L 170 281 L 171 281 L 173 279 L 174 279 L 176 277 L 177 277 L 179 275 L 180 275 L 182 273 L 183 273 L 185 271 L 186 271 L 188 269 L 189 269 L 191 267 L 192 267 L 194 265 L 195 265 L 197 263 L 198 263 L 200 261 L 201 261 L 203 259 L 204 259 L 206 257 L 207 257 L 209 255 L 210 255 L 212 253 L 213 253 L 215 251 L 216 251 L 218 249 L 219 249 L 221 247 L 222 247 L 224 245 L 225 245 L 227 243 L 228 243 L 230 241 L 231 241 L 233 239 L 234 239 L 236 237 L 237 237 L 239 235 L 240 235 L 242 233 L 243 233 L 245 231 L 246 231 L 256 224 L 256 220 L 257 219 L 257 216 L 256 215 L 256 54 L 254 56 L 250 58 L 247 61 L 246 61 L 243 64 L 236 68 L 226 76 L 225 76 L 223 78 L 219 80 L 216 83 L 215 83 L 213 85 L 206 89 L 203 92 L 196 96 L 193 99 L 186 103 L 183 106 L 182 106 L 180 108 L 173 112 L 170 115 L 169 115 L 164 119 L 164 120 L 166 122 L 167 122 L 174 128 L 176 128 L 180 125 L 181 125 L 184 122 L 188 120 L 191 117 L 198 113 L 201 110 L 202 110 L 204 108 L 211 104 L 214 101 L 215 101 L 217 99 L 224 95 L 227 92 L 231 90 L 237 85 L 239 84 L 241 85 L 241 216 L 238 219 L 237 219 L 232 223 L 229 224 L 227 226 L 223 228 L 220 231 L 217 232 L 215 234 L 211 236 L 208 239 L 202 242 L 200 244 L 199 244 L 197 246 L 196 246 L 194 248 L 193 248 L 191 250 L 190 250 L 188 252 L 187 252 L 185 254 L 184 254 L 182 256 L 181 256 L 179 258 L 178 258 L 176 260 L 175 260 L 173 262 L 172 262 L 170 264 L 163 268 L 160 271 L 159 271 L 154 275 L 151 275 L 149 273 L 148 273 L 146 271 L 145 271 L 143 269 L 142 269 L 140 267 L 139 267 L 137 265 L 136 265 L 134 263 L 133 263 L 131 261 L 130 261 L 128 259 L 127 259 L 125 257 L 124 257 L 122 255 L 121 255 L 119 253 L 118 253 L 116 251 L 115 251 L 92 235 L 86 232 L 80 227 L 77 226 L 75 224 L 68 220 L 64 216 L 64 85 L 66 84 L 68 86 L 69 86 L 72 89 L 73 89 L 75 91 L 82 95 L 85 98 L 86 98 L 92 103 L 93 103 L 95 105 L 102 109 L 105 112 L 106 112 L 112 117 L 113 117 L 115 119 L 122 123 L 125 126 L 126 126 L 128 128 L 129 128 L 131 130 L 138 134 L 145 140 L 152 144 L 159 150 L 163 152 L 166 155 L 167 155 L 175 161 L 177 161 L 180 158 L 181 158 L 183 156 L 184 156 L 186 154 L 187 154 L 189 152 L 190 152 L 192 150 L 199 146 L 202 143 L 203 143 L 210 138 L 211 139 L 211 204 L 201 211 L 200 211 L 198 213 L 197 213 L 195 215 L 194 215 L 192 217 L 191 217 L 189 219 L 188 219 L 186 221 L 185 221 L 183 223 L 182 223 L 180 225 L 179 225 L 177 227 L 176 227 L 174 229 L 173 229 L 171 231 L 170 231 L 168 233 L 167 233 L 165 235 L 164 235 L 162 237 L 161 237 L 159 239 L 158 239 L 156 241 L 155 241 L 153 243 L 152 243 L 150 241 L 149 241 L 147 239 L 146 239 L 144 237 L 143 237 L 141 235 L 140 235 L 138 233 L 137 233 L 135 231 L 134 231 L 132 229 L 131 229 L 108 213 L 105 212 L 102 209 L 99 208 L 94 204 L 94 141 L 93 140 L 94 139 L 98 140 L 104 145 L 105 145 L 128 161 L 130 161 L 140 153 L 141 153 L 137 149 L 134 148 L 131 145 L 130 145 L 127 142 L 120 138 L 117 135 L 116 135 L 114 133 L 113 133 L 111 131 L 110 131 L 108 129 L 101 125 L 98 122 L 97 122 L 95 120 L 88 116 L 85 113 L 78 109 L 78 211 L 88 218 L 89 218 L 91 220 L 92 220 L 94 222 L 95 222 L 97 224 L 98 224 L 100 226 L 101 226 L 103 228 L 104 228 L 106 230 L 107 230 L 109 232 L 110 232 L 112 234 L 113 234 L 115 236 L 116 236 L 118 238 L 119 238 L 121 240 L 122 240 L 124 242 L 125 242 L 127 244 L 128 244 L 130 246 L 131 246 L 133 248 L 134 248 L 136 250 L 137 250 L 139 252 L 140 252 L 142 254 L 143 254 L 145 256 L 146 256 L 148 258 L 149 258 L 151 260 L 155 259 L 157 257 L 158 257 L 160 255 L 161 255 L 163 253 L 164 253 L 166 251 L 167 251 L 169 249 L 170 249 L 172 247 L 173 247 L 175 245 L 176 245 L 178 243 L 179 243 L 181 241 L 182 241 L 184 239 L 185 239 L 187 237 L 188 237 L 211 221 L 214 220 L 217 217 L 223 214 L 227 210 L 227 109 L 224 110 L 222 112 L 218 114 L 215 117 L 214 117 L 212 119 L 208 121 L 205 124 L 204 124 L 202 126 L 201 126 L 199 128 L 192 132 L 189 135 L 186 136 L 183 139 L 182 139 L 177 143 L 174 143 L 168 138 L 167 138 L 161 133 L 160 133 L 157 130 L 153 128 L 150 125 L 143 121 L 133 113 L 132 113 L 130 111 L 126 109 L 123 106 L 122 106 L 120 104 L 113 100 L 110 97 L 109 97 L 107 95 L 100 91 L 97 88 L 90 84 L 87 81 L 83 79 L 80 76 L 73 72 L 70 69 L 63 65 L 56 59 L 55 59 L 49 54 Z"/></svg>
            <span class="text-[20px] font-bold tracking-tight text-[#1d1d1f]">Musoftware</span>
        </a>

        <nav class="hidden lg:flex items-center gap-6 text-[14px] font-medium" aria-label="{{ $t('القائمة', 'Main menu') }}">
            <a href="/#services" class="text-[#1d1d1f]/70 hover:text-[#0071e3] transition-colors">{{ $t('اللي أقدر أعمله', 'What I can build') }}</a>
            <a href="/#work" class="text-[#1d1d1f]/70 hover:text-[#0071e3] transition-colors">{{ $t('شغلي', 'My work') }}</a>
            <a href="/#how" class="text-[#1d1d1f]/70 hover:text-[#0071e3] transition-colors">{{ $t('إزاي بشتغل', 'How I work') }}</a>
            <a href="/#contact" class="text-[#1d1d1f]/70 hover:text-[#0071e3] transition-colors">{{ $t('كلمني', 'Contact') }}</a>
            <a href="/about/mahmoud-amin" class="{{ $linkClass('about/*') }}">{{ $t('عني', 'About') }}</a>
        </nav>

        <div class="flex items-center gap-2 shrink-0">
            @if ($langSwitch)
                <a href="{{ $langSwitch['url'] }}" lang="{{ $langSwitch['lang'] }}" hreflang="{{ $langSwitch['lang'] }}" class="hidden lg:inline-flex items-center gap-1 p-2 text-[14px] text-[#1d1d1f]/70 hover:text-[#0071e3] transition-colors">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.7 3.8 5.7 3.8 9s-1.3 6.3-3.8 9c-2.5-2.7-3.8-5.7-3.8-9S9.5 5.7 12 3z"/></svg>
                    {{ $langSwitch['label'] }}
                </a>
            @endif

            @auth
                <a href="/dashboard" class="hidden lg:inline-flex items-center justify-center px-4 py-2 rounded-lg border border-black/15 text-[14px] font-medium text-[#1d1d1f] hover:bg-[#f5f5f7] transition-colors">{{ $t('لوحة التحكم', 'Dashboard') }}</a>
            @else
                <a href="{{ route('social.google.redirect') }}" class="hidden lg:inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg border border-black/15 text-[14px] font-medium text-[#1d1d1f] hover:bg-[#f5f5f7] transition-colors">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
                    {{ $t('دخول بـ Google', 'Sign in with Google') }}
                </a>
                <a href="/login" style="background-color: #0071e3; color: #ffffff;" class="hidden lg:inline-flex items-center justify-center px-4 py-2 rounded-lg text-[14px] font-medium hover:bg-[#0077ed] transition-colors">{{ $t('دخول', 'Sign in') }}</a>
            @endauth

            <button type="button" onclick="this.setAttribute('aria-expanded', document.getElementById('site-mobile-menu').classList.toggle('is-open') ? 'true' : 'false')" aria-expanded="false" aria-controls="site-mobile-menu" class="calm-press lg:hidden p-2 text-[#1d1d1f] hover:text-[#0071e3]" aria-label="{{ $t('القائمة', 'Menu') }}">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </div>

    <div id="site-mobile-menu" class="site-menu lg:hidden">
        <div>
            <div class="border-t border-black/5 bg-white px-5 py-3 text-[15px] font-medium text-[#1d1d1f]">
                <a href="/#services" class="flex items-center min-h-[48px] border-b border-black/5">{{ $t('اللي أقدر أعمله', 'What I can build') }}</a>
                <a href="/#work" class="flex items-center min-h-[48px] border-b border-black/5">{{ $t('شغلي', 'My work') }}</a>
                <a href="/#how" class="flex items-center min-h-[48px] border-b border-black/5">{{ $t('إزاي بشتغل', 'How I work') }}</a>
                <a href="/#contact" class="flex items-center min-h-[48px] border-b border-black/5">{{ $t('كلمني', 'Contact') }}</a>
                <a href="/about/mahmoud-amin" class="flex items-center min-h-[48px] border-b border-black/5">{{ $t('عني', 'About') }}</a>
                @if ($langSwitch)
                    <a href="{{ $langSwitch['url'] }}" lang="{{ $langSwitch['lang'] }}" class="flex items-center min-h-[48px] border-b border-black/5">{{ $langSwitch['label'] }}</a>
                @endif
                <div class="pt-3 flex gap-2">
                    @auth
                        <a href="/dashboard" class="calm-press flex-1 text-center py-2.5 rounded-lg border border-black/15 text-sm font-semibold hover:bg-[#f5f5f7]">{{ $t('لوحة التحكم', 'Dashboard') }}</a>
                    @else
                        <a href="{{ route('social.google.redirect') }}" class="calm-press flex-1 text-center py-2.5 rounded-lg border border-black/15 text-sm font-semibold hover:bg-[#f5f5f7]">Google</a>
                        <a href="/login" style="background-color: #0071e3; color: #ffffff;" class="calm-press flex-1 text-center py-2.5 rounded-lg text-sm font-semibold hover:bg-[#0077ed]">{{ $t('دخول', 'Sign in') }}</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</header>
