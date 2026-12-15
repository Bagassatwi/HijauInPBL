document.addEventListener("DOMContentLoaded", function() {
    const canvas = document.getElementById('weeklyCanvas');
    if (!canvas) return;

    let rawData;
    try {
      rawData = JSON.parse(canvas.dataset.chart || '[]');
    } catch (error) {
      console.error('Unable to read dashboard chart data.', error);
      return;
    }

    const ctx = canvas.getContext('2d');
    const dpr = window.devicePixelRatio || 1;

    function renderChart() {
      const rect = canvas.getBoundingClientRect();
      canvas.width = rect.width * dpr;
      canvas.height = rect.height * dpr;
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

      const width = rect.width;
      const height = rect.height;
      const padding = {
        top: 20,
        right: 10,
        bottom: 30,
        left: 35
      };
      const chartWidth = width - padding.left - padding.right;
      const chartHeight = height - padding.top - padding.bottom;
      const maxY = 500;

      ctx.clearRect(0, 0, width, height);

      ctx.strokeStyle = '#F2F4F7';
      ctx.fillStyle = '#667085';
      ctx.font = '12px sans-serif';
      ctx.lineWidth = 1;

      const steps = 5;
      for (let i = 0; i <= steps; i++) {
        const val = (maxY / steps) * i;
        const y = height - padding.bottom - (val / maxY) * chartHeight;
        ctx.beginPath();
        ctx.moveTo(padding.left, y);
        ctx.lineTo(width - padding.right, y);
        ctx.stroke();
        ctx.fillText(val, 0, y + 4);
      }

      function drawSeries(key, strokeColor, fillColor) {
        ctx.beginPath();
        rawData.forEach((d, i) => {
          const x = padding.left + (i / (rawData.length - 1)) * chartWidth;
          const y = height - padding.bottom - (d[key] / maxY) * chartHeight;
          if (i === 0) ctx.moveTo(x, y);
          else ctx.lineTo(x, y);
        });

        ctx.strokeStyle = strokeColor;
        ctx.lineWidth = 3;
        ctx.stroke();

        const lastX = padding.left + chartWidth;
        const firstX = padding.left;
        const bottomY = height - padding.bottom;

        ctx.lineTo(lastX, bottomY);
        ctx.lineTo(firstX, bottomY);
        ctx.closePath();
        ctx.fillStyle = fillColor;
        ctx.fill();
      }

      rawData.forEach((d, i) => {
        const x = padding.left + (i / (rawData.length - 1)) * chartWidth;
        ctx.fillStyle = '#667085';
        ctx.fillText(d.day, x - 8, height - 8);
      });

      drawSeries('co2', '#7AC943', 'rgba(122, 201, 67, 0.15)');
      drawSeries('eco', '#11773D', 'rgba(17, 119, 61, 0.15)');
    }

    renderChart();
    window.addEventListener('resize', renderChart);
  });
