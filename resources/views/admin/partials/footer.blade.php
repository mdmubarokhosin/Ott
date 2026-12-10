{{-- Pulse-UI Footer clone (border-t, bg-card/60, h-14, MD MUBAROK credits) --}}
<footer class="border-t border-white/10">
    <div class="flex h-14 w-full flex-col items-center justify-center gap-0.5 bg-[rgba(13,19,33,0.6)] text-sm text-[#9dabbe] px-4 sm:h-14 sm:flex-row sm:items-center sm:justify-between sm:gap-2">
        <a href="https://www.mdmubarok.com/" target="_blank" rel="noopener noreferrer" class="hover:underline">
            © {{ date('Y') }} <span class="font-medium text-[#f8fafc]">MD MUBAROK</span>. {{__('All rights reserved.')}}
        </a>
        <span class="text-center">
            {{__('Built with')}} <span class="font-medium text-[#f8fafc]">
                <a href="https://www.mdmubarok.com/" target="_blank" rel="noopener noreferrer" class="hover:underline">Pulse UI</a>
            </span>
        </span>
    </div>
</footer>
