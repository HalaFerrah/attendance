function renderCourseChart(canvasId, summaryRows){
  const labels = summaryRows.map(r => r.code);
  const present = summaryRows.map(r => Number(r.total_present || 0));
  const absent = summaryRows.map(r => Number(r.total_absent || 0));
  const ctx = document.getElementById(canvasId).getContext('2d');
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels,
      datasets: [
        { label:'Present', data:present, backgroundColor:'rgba(31,111,235,0.7)' },
        { label:'Absent', data:absent, backgroundColor:'rgba(235,87,87,0.7)' }
      ]
    },
    options: {
      responsive:true,
      plugins:{ legend:{ labels:{ color:'#FFFFFF' } } },
      scales:{
        x:{ ticks:{ color:'#7FB3FF' }, grid:{ color:'rgba(255,255,255,0.08)' } },
        y:{ ticks:{ color:'#7FB3FF' }, grid:{ color:'rgba(255,255,255,0.08)' } }
      }
    }
  });
}
