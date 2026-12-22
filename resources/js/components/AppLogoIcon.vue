<script setup lang="ts">
import { useId } from 'vue';

// The bar's colors come from the --logo-* variables in app.css.
const gradientId = useId();
</script>

<template>
    <svg
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 72 62"
        aria-hidden="true"
    >
        <defs>
            <linearGradient :id="gradientId">
                <stop stop-color="var(--logo-edge)" />
                <stop offset="0.3" stop-color="var(--logo-middle)" />
                <stop offset="0.65" stop-color="var(--logo-middle)" />
                <stop offset="1" stop-color="var(--logo-edge)" />
            </linearGradient>
        </defs>
        <path
            :fill="`url(#${gradientId})`"
            d="M12.8 0H61.2C62.6 0 63.3 1 62.8 2.3C60.6 10.4 56.6 16.4 47.6 16.4H45.2C41.9 16.4 39.9 18.2 39.9 21.2V29C39.9 29.8 39.6 30.4 39 30.9L29.1 39.4C28.5 39.9 28 39.9 27.4 39.4L22.8 35.7C22.2 35.2 21.9 34.6 22 33.8L23 19.4C23.1 17.4 22.2 16.4 20.4 16.4H1.9C.6 16.4 0 15.5.2 14.2C1.6 6.4 5.6 0 12.8 0Z"
        />
        <path
            fill="var(--brand-sky)"
            d="M22.3 29.7C27 25.5 33 22.1 39.9 20.5V29C39.9 29.8 39.6 30.4 39 30.9L29.1 39.4C28.5 39.9 28 39.9 27.4 39.4L22.8 35.7C22.2 35.2 21.9 34.6 22 33.8Z"
        />
        <path
            fill="var(--brand-sky)"
            d="M28.2 47.2L19.4 40.1C17 38.2 13.5 39.7 14.4 43.2C15.4 47.2 19 53.8 22.3 58.6C25.3 62.9 31 62.7 34.2 59.1L71.2 17C72.1 15.9 71 14.7 69.8 15.3C55 22.8 41.6 35 28.2 47.2Z"
        />
    </svg>
</template>
