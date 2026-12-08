const headerMenuButton = document.getElementById('header-menu-button');
const headerMenu = document.getElementById('header-menu');
const isDesktop = matchMedia('(min-width:769px)')


if (headerMenu && headerMenuButton) {
    function menuToggle() {
        const isOpen = this.getAttribute('aria-expanded') !== 'true';


        document.body.classList.toggle('max-md:overflow-hidden', isOpen);


        this.setAttribute('aria-expanded', String(isOpen));
        headerMenu.dataset.opened = String(isOpen);
    }


    headerMenuButton.addEventListener('click', menuToggle);

    isDesktop.addEventListener('change', () => {
        console.log('change')
        document.body.classList.remove('max-md:overflow-hidden');
        headerMenuButton.setAttribute('aria-expanded', 'false');
        headerMenu.dataset.opened = 'false';
    })
}


const selects = document.querySelectorAll('.select');

if (selects.length > 0) {

    let activeSelect = null;
    function resetDropdown(dropdown) {
        activeSelect.dataset.open = 'false'
        activeSelect.classList.remove('select--above')
        dropdown.style.maxHeight = ``
        activeSelect = null;
    }

    document.body.addEventListener('click', (e) => {
        const select = e.target.closest('.select');
        const dropdown = select?.querySelector('.select__dropdown');
        const trigger = e.target.closest('.select__trigger');
        const button = e.target.closest('.select__button')

        if(activeSelect  && select !== activeSelect) {
            resetDropdown(activeSelect.querySelector('.select__dropdown'))
        }
        if (trigger) {
            const isOpen = select.dataset.open === 'true';
            if (!isOpen) {
                const rect = select.getBoundingClientRect();
                const bottomEmptyHeight = window.innerHeight - rect.bottom;
                const dropdownHeight = dropdown.offsetHeight;
                const reserve = 16;


                if (bottomEmptyHeight < dropdownHeight + reserve  && bottomEmptyHeight  < rect.top) {
                    select.classList.add('select--above')
                }

                const maxSize = Math.max(bottomEmptyHeight, rect.top)
                if(maxSize - reserve < 260) {
                    dropdown.style.maxHeight = `${maxSize - reserve}px`
                }
            } else {
                select.classList.remove('select--above')
                dropdown.style.maxHeight = ``
            }
            select.dataset.open = String(!isOpen);
            activeSelect = isOpen ? null : select;

            if (!isOpen) return
        }



        if (button) {
            activeSelect.querySelector('.select__value').textContent = button.dataset.value;
            activeSelect.querySelector('input').value = button.dataset.value;
            resetDropdown(dropdown)
        }
    })
}
