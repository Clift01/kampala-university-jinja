document.addEventListener('DOMContentLoaded',()=>{
    const b=document.getElementById('menu'),n=document.getElementById('nav');
    if(b&&n)b.addEventListener('click',()=>n.classList.toggle('open'));

    const slides=document.querySelectorAll('.hero-slide');
    if(slides.length>1&&!window.matchMedia('(prefers-reduced-motion: reduce)').matches){
        let current=0;
        window.setInterval(()=>{
            if(document.hidden)return;
            slides[current].classList.remove('is-active');
            current=(current+1)%slides.length;
            slides[current].classList.add('is-active');
        },6000);
    }

    const chapterTrack=document.querySelector('.chapter-carousel-track');
    const chapterSlides=chapterTrack?chapterTrack.querySelectorAll('.chapter-carousel-image'):[];
    if(chapterTrack&&chapterSlides.length>1&&!window.matchMedia('(prefers-reduced-motion: reduce)').matches){
        let current=0;
        window.setInterval(()=>{
            if(document.hidden)return;
            current=(current+1)%chapterSlides.length;
            chapterTrack.style.transform=`translateX(-${current*100/chapterSlides.length}%)`;
        },5000);
    }

    const campusSlides=document.querySelectorAll('.campus-gallery-slide');
    if(campusSlides.length>1&&!window.matchMedia('(prefers-reduced-motion: reduce)').matches){
        let current=0;
        window.setInterval(()=>{
            if(document.hidden)return;
            campusSlides[current].classList.remove('is-active');
            current=(current+1)%campusSlides.length;
            campusSlides[current].classList.add('is-active');
        },7000);
    }

    const newsSlides=document.querySelectorAll('.news-hero-slide');
    if(newsSlides.length>1&&!window.matchMedia('(prefers-reduced-motion: reduce)').matches){
        let current=0;
        window.setInterval(()=>{
            if(document.hidden)return;
            newsSlides[current].classList.remove('is-active');
            current=(current+1)%newsSlides.length;
            newsSlides[current].classList.add('is-active');
        },8000);
    }

    const calendar=document.querySelector('[data-calendar]');
    if(calendar){
        const monthTitle=calendar.querySelector('[data-calendar-month]');
        const daysContainer=calendar.querySelector('[data-calendar-days]');
        const today=new Date();
        let visibleMonth=new Date(today.getFullYear(),today.getMonth(),1);

        const renderCalendar=()=>{
            const year=visibleMonth.getFullYear();
            const month=visibleMonth.getMonth();
            monthTitle.textContent=visibleMonth.toLocaleDateString(undefined,{month:'long',year:'numeric'});
            daysContainer.replaceChildren();

            const firstWeekday=(new Date(year,month,1).getDay()+6)%7;
            const daysInMonth=new Date(year,month+1,0).getDate();
            for(let index=0;index<firstWeekday;index++){
                const emptyDay=document.createElement('span');
                emptyDay.className='calendar-day calendar-day-empty';
                emptyDay.setAttribute('aria-hidden','true');
                daysContainer.append(emptyDay);
            }
            for(let day=1;day<=daysInMonth;day++){
                const dateCell=document.createElement('span');
                dateCell.className='calendar-day';
                dateCell.textContent=day;
                if(year===today.getFullYear()&&month===today.getMonth()&&day===today.getDate()){
                    dateCell.classList.add('is-today');
                    dateCell.setAttribute('aria-current','date');
                }
                daysContainer.append(dateCell);
            }
        };

        calendar.querySelector('[data-calendar-prev]').addEventListener('click',()=>{
            visibleMonth=new Date(visibleMonth.getFullYear(),visibleMonth.getMonth()-1,1);
            renderCalendar();
        });
        calendar.querySelector('[data-calendar-next]').addEventListener('click',()=>{
            visibleMonth=new Date(visibleMonth.getFullYear(),visibleMonth.getMonth()+1,1);
            renderCalendar();
        });
        renderCalendar();
    }

    const eventSlides=document.querySelectorAll('.campus-event-slide');
    if(eventSlides.length>1&&!window.matchMedia('(prefers-reduced-motion: reduce)').matches){
        let current=0;
        window.setInterval(()=>{
            if(document.hidden)return;
            eventSlides[current].classList.remove('is-active');
            current=(current+1)%eventSlides.length;
            eventSlides[current].classList.add('is-active');
        },6500);
    }

    const programmeCards=document.querySelectorAll('.programme-card');
    if(programmeCards.length&&'IntersectionObserver' in window&&!window.matchMedia('(prefers-reduced-motion: reduce)').matches){
        const revealObserver=new IntersectionObserver((entries,observer)=>{
            entries.forEach(entry=>{
                if(entry.isIntersecting){
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },{threshold:.2});
        programmeCards.forEach(card=>{
            card.classList.add('programme-card--reveal');
            revealObserver.observe(card);
        });
    }
});