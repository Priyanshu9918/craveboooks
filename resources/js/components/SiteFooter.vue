<template>
    <footer class="border-t border-ink/10 bg-paper">
        <div class="mx-auto flex max-w-7xl flex-col gap-5 px-5 py-8 text-sm text-stone sm:flex-row sm:items-center sm:justify-between lg:px-8">
            <RouterLink :to="{ name: 'home' }" class="font-display text-lg text-ink">CraveBooks</RouterLink>
            <p class="m-0">Good books find their people.</p>
            <div class="flex gap-5">
                <RouterLink class="hover:text-ink" :to="{ name: 'books' }">Books</RouterLink>
                <RouterLink class="hover:text-ink" :to="{ name: 'contact' }">Contact</RouterLink>
            </div>
            <p class="m-0">© {{ new Date().getFullYear() }} CraveBooks</p>
        </div>
    </footer>
</template>
