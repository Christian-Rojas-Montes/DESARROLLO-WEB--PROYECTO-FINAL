import { Calendar } from '@fullcalendar/core'
import dayGridPlugin from '@fullcalendar/daygrid'
import timeGridPlugin from '@fullcalendar/timegrid'

document.addEventListener('DOMContentLoaded', () => {
  const el = document.getElementById('calendar')
  if (!el) return
  const calendar = new Calendar(el, {
    plugins: [dayGridPlugin, timeGridPlugin],
    initialView: 'dayGridMonth',
    height: 'auto',
    headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek,timeGridDay' },
    events: async (info, success, failure) => {
      try {
        const res = await fetch('/api/calendar/events?start='+info.startStr+'&end='+info.endStr)
        const data = await res.json()
        success(data)
      } catch(e){ failure(e) }
    }
  })
  calendar.render()
})