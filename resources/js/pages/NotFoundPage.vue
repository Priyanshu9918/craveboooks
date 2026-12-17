<template>
    <main class="flex min-h-screen items-center justify-center bg-paper px-5 text-center">
        <div class="max-w-lg">
            <p class="eyebrow mb-3">This page is between chapters</p>
            <h1 class="m-0 font-display text-6xl tracking-tight text-ink">Nothing here.</h1>
            <p class="mt-4 text-stone">The page may have moved, but there are plenty more stories on the shelf.</p>
            <RouterLink class="btn-primary mt-5" :to="{ name: 'home' }">Return to CraveBooks →</RouterLink>
        </div>
    </main>
</template>
