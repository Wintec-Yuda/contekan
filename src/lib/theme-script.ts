/** Dijalankan sebelum halaman digambar, supaya tema pilihan tidak berkedip. Tanpa pilihan, temanya gelap. */
export const themeScript = `try{if(localStorage.getItem("theme")==="light")document.documentElement.dataset.theme="light"}catch{}`;
