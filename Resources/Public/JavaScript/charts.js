function increase_brightness(hex, percent) {
    // strip the leading # if it's there
    hex = hex.replace(/^\s*#|\s*$/g, '');

    // convert 3 char codes --> 6, e.g. `E0F` --> `EE00FF`
    if (hex.length == 3) {
        hex = hex.replace(/(.)/g, '$1$1');
    }

    var r = parseInt(hex.substr(0, 2), 16),
        g = parseInt(hex.substr(2, 2), 16),
        b = parseInt(hex.substr(4, 2), 16);

    return '#' +
        ((0 | (1 << 8) + r + (256 - r) * percent / 100).toString(16)).substr(1) +
        ((0 | (1 << 8) + g + (256 - g) * percent / 100).toString(16)).substr(1) +
        ((0 | (1 << 8) + b + (256 - b) * percent / 100).toString(16)).substr(1);
}

const text = document.body.innerHTML
    .replace(/[\r\n]+/g, '')
    .replace(/\s{2,}/g, ' ')
    .replace(/<script\b[^>]*>[\s\S]*?<\/script>/gi, '');

let data = categories.map(c => {
    const regex = new RegExp(c.categoryRegexRule, 'g');
    const matches = text.match(regex);
    return matches ? matches.length : 0
})

let labels = categories.map(c => c.categoryTitle)
let borderColors = categories.map(c => c.categoryColor)
let backgroundColors = categories.map(c => increase_brightness(c.categoryColor, 50))

if (hideZeroValues) {
    const keep = data.map(value => value !== 0);
    data = data.filter((_, i) => keep[i]);
    labels = labels.filter((_, i) => keep[i]);
    borderColors = borderColors.filter((_, i) => keep[i]);
    backgroundColors = backgroundColors.filter((_, i) => keep[i]);
}

let sum = data.reduce((acc, v) => acc + v, 0);



window.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('chartCanvas').getContext('2d');
    new Chart(ctx, {
        type: chartType,
        labels: labels,
        data: {
            labels: labels,
            datasets: [
                {
                    data: data,
                    borderWidth: 2,
                    borderColor: borderColors,
                    backgroundColor: backgroundColors,
                }]
        },
        options: {
            maintainAspectRatio: maxHeight == 0,
            responsive: true,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            const value = context.parsed.y ?? context.parsed;
                            return `${value} ` + tooltipSummaryText.replace('{summary}', sum);
                        }
                    }
                }

            },
            scales: {
                y: {
                    //beginAtZero: false,
                    suggestedMax: Math.max(...data) * 1.05,
                }
            }
        }
    });
});