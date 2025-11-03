document.addEventListener('DOMContentLoaded', () => {
    // Берём все label, у которых есть .form-label
    const labeledGroups = document.querySelectorAll('label:has(.form-label)');

    labeledGroups.forEach((group) => {
        const formLabel = group.querySelector('.form-label');
        if (!formLabel) return;

        // Все контролы внутри label (кроме hidden)
        const controls = group.querySelectorAll(
            'input:not([type="hidden"]), textarea, select'
        );

        const isControlFilled = (el) => {
            if (el.disabled) return false;

            // checkbox/radio — считаем "заполнено", если отмечено
            if (el.type === 'checkbox' || el.type === 'radio') return el.checked;

            // file — если есть выбранные файлы
            if (el.type === 'file') return el.files && el.files.length > 0;

            // select — если выбран не пустой value
            if (el.tagName === 'SELECT') return (el.value ?? '').trim() !== '';

            // обычные input/textarea
            return (el.value ?? '').trim() !== '';
        };

        const updateFilled = () => {
            const anyFilled = Array.from(controls).some(isControlFilled);
            formLabel.classList.toggle('filled', anyFilled);
        };

        // Инициализация
        updateFilled();

        // Слушаем любые изменения
        controls.forEach((el) => {
            // универсально
            el.addEventListener('input', updateFilled);
            el.addEventListener('change', updateFilled);
            el.addEventListener('blur', updateFilled);

            // На случай плагинов типа intl-tel-input или прочих кастомных событий
            el.addEventListener('countrychange', updateFilled);
        });

        // На случай автозаполнения браузером
        setTimeout(updateFilled, 120);
    });

    // Сброс формы — убираем .filled
    document.querySelectorAll('form').forEach((form) => {
        form.addEventListener('reset', () => {
            setTimeout(() => {
                form.querySelectorAll('label .form-label').forEach((l) => l.classList.remove('filled'));
            }, 0);
        });
    });
});
