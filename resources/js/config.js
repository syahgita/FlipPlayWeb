const rawBaseUrl = import.meta.env.VITE_API_BASE_URL || `${window.location.origin}/api`;

export const API_BASE_URL = rawBaseUrl.replace(/\/+$/, '');

export const TOKEN_STORAGE_KEY = 'token';
export const ROLE_STORAGE_KEY = 'userRole';
export const USER_STORAGE_KEY = 'flipplay_user';

export const DEFAULT_THUMBNAILS = {
    Anime: '/images/Anime.jpg',
    Drama: '/images/Drama.jpg',
    Manga: '/images/Manga.jpg',
    'Light Novel': '/images/Light_Novel.jpg',
};
