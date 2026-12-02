import Alpine from 'alpinejs';
import Swal from 'sweetalert2';
import { createIcons, icons } from 'lucide';
import Swiper from 'swiper';
import { Navigation, Pagination } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import ApexCharts from 'apexcharts';

window.Alpine = Alpine;
window.Swal = Swal;
window.lucide = { createIcons, icons };
window.Swiper = Swiper;
window.SwiperModules = { Navigation, Pagination };
window.ApexCharts = ApexCharts;

window.refreshLucideIcons = () => {
    createIcons({ icons });
};

window.wikramaToast = (type, message) => {
    const isDark = document.documentElement.classList.contains('dark');
    const iconMap = {
        success: 'success',
        info: 'info',
        warning: 'warning',
        error: 'error',
    };

    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: iconMap[type] || 'info',
        title: message,
        showConfirmButton: false,
        timer: 3500,
        timerProgressBar: true,
        background: isDark ? '#18181b' : '#ffffff',
        color: isDark ? '#f4f4f5' : '#0f172a',
        didOpen: (toast) => {
            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;
        },
    });
};

window.confirmAction = (formElement, title, text, confirmButtonText = 'Ya, Lanjutkan') => {
    const isDark = document.documentElement.classList.contains('dark');

    Swal.fire({
        title,
        text,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3b5978',
        cancelButtonColor: isDark ? '#3f3f46' : '#64748b',
        confirmButtonText,
        cancelButtonText: 'Batal',
        background: isDark ? '#18181b' : '#ffffff',
        color: isDark ? '#f4f4f5' : '#0f172a',
    }).then((result) => {
        if (result.isConfirmed && formElement) {
            formElement.submit();
        }
    });
};

document.addEventListener('DOMContentLoaded', () => {
    window.refreshLucideIcons();
});

Alpine.start();
