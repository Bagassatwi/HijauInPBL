<div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-4 border-b border-[#E8ECEA]">
    <div class="space-y-1">
        <h1 class="text-[28px] md:text-[32px] font-extrabold tracking-tight text-[#0B0F1F]">
            <?= htmlspecialchars($directoryHeading, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
        </h1>
        <p class="text-sm text-[#667085]">
            Temukan gerakan peduli lingkungan di sekitarmu.
        </p>
    </div>

    <form method="get" class="w-full md:w-80 relative flex items-center">
        <span class="material-symbols-outlined absolute left-3.5 text-[#667085] text-lg pointer-events-none">search</span>
        <input
            class="w-full h-10 pl-10 pr-4 rounded-xl bg-[#F4F7F5] text-sm text-[#0B0F1F] placeholder:text-[#667085] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#076635]/30 transition-all"
            placeholder="<?= htmlspecialchars($directorySearchPlaceholder, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
            type="search"
            name="q"
            value="<?= htmlspecialchars($searchTerm, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
            aria-label="<?= htmlspecialchars($directorySearchLabel, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" />
    </form>
</div>
