export function initFitnessCalculators() {
    const root = document.querySelector('[data-calculators]');
    if (!root) {
        return;
    }

    const tabs = root.querySelectorAll('[data-calc-tab]');
    const panels = root.querySelectorAll('[data-calc-panel]');

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const target = tab.getAttribute('data-calc-tab');
            tabs.forEach((t) => {
                const active = t === tab;
                t.classList.toggle('bg-gold', active);
                t.classList.toggle('text-obsidian', active);
                t.classList.toggle('text-stone', !active);
                t.classList.toggle('hover:text-ivory', !active);
            });
            panels.forEach((panel) => {
                panel.classList.toggle('hidden', panel.getAttribute('data-calc-panel') !== target);
            });
        });
    });

    // Macro & TDEE Calculator (Mifflin-St Jeor)
    const macroInputs = root.querySelectorAll('[data-macro-input]');
    const getMacro = (name) => root.querySelector(`[data-macro-input="${name}"]`)?.value || '';
    const setMacroOut = (name, val) => {
        const el = root.querySelector(`[data-macro-out="${name}"]`);
        if (el) {
            el.textContent = val;
        }
    };

    const computeMacros = () => {
        const gender = getMacro('gender');
        const age = Math.max(14, Math.min(90, Number(getMacro('age')) || 26));
        const rawWeight = Math.max(30, Number(getMacro('weight')) || 82);
        const unit = getMacro('unit');
        const weightKg = unit === 'lbs' ? rawWeight * 0.453592 : rawWeight;
        const heightCm = Math.max(120, Math.min(240, Number(getMacro('height')) || 180));
        const activity = Number(getMacro('activity')) || 1.55;
        const goal = getMacro('goal');

        const baseBmr = 10 * weightKg + 6.25 * heightCm - 5 * age;
        const bmr = gender === 'female' ? baseBmr - 161 : baseBmr + 5;
        const tdee = bmr * activity;

        let targetCalories = tdee;
        let proteinPerKg = 2.0;
        let fatShare = 0.25;

        if (goal === 'cut') {
            targetCalories = Math.max(1300, tdee - 450);
            proteinPerKg = 2.2;
            fatShare = 0.23;
        } else if (goal === 'bulk') {
            targetCalories = tdee + 300;
            proteinPerKg = 1.9;
            fatShare = 0.25;
        }

        const calories = Math.round(targetCalories / 10) * 10;
        const proteinG = Math.round(weightKg * proteinPerKg);
        const fatsG = Math.round((calories * fatShare) / 9);
        const remainingCals = Math.max(0, calories - proteinG * 4 - fatsG * 9);
        const carbsG = Math.round(remainingCals / 4);
        const waterLiters = (weightKg * 0.042).toFixed(1);

        setMacroOut('calories', calories.toLocaleString());
        setMacroOut('water', `${waterLiters} L`);
        setMacroOut('protein', `${proteinG}g`);
        setMacroOut('protein-meal', `${Math.round(proteinG / 4)}g`);
        setMacroOut('carbs', `${carbsG}g`);
        setMacroOut('carbs-meal', `${Math.round(carbsG / 4)}g`);
        setMacroOut('fats', `${fatsG}g`);
        setMacroOut('fats-meal', `${Math.round(fatsG / 4)}g`);
    };

    macroInputs.forEach((el) => {
        el.addEventListener('input', computeMacros);
        el.addEventListener('change', computeMacros);
    });
    computeMacros();

    // 1RM Strength Calculator (Epley Formula)
    const onermInputs = root.querySelectorAll('[data-onerm-input]');
    const getOnerm = (name) => root.querySelector(`[data-onerm-input="${name}"]`)?.value || '';
    const setOnermOut = (name, val) => {
        const el = root.querySelector(`[data-onerm-out="${name}"]`);
        if (el) {
            el.textContent = val;
        }
    };
    const tableEl = root.querySelector('[data-onerm-table]');
    const recsEl = root.querySelector('[data-onerm-recs]');

    const liftGearMap = {
        squat: [
            { label: '7mm Competition Knee Sleeves', href: '/products/competition-neoprene-knee-sleeves-7mm', primary: true },
            { label: 'Titan 13mm Pro Lever Belt', href: '/products/titan-13mm-pro-lever-belt', primary: false },
        ],
        deadlift: [
            { label: 'Pro Figure-8 Lifting Straps', href: '/products/pro-figure-8-heavy-lifting-straps', primary: true },
            { label: 'Titan 13mm Pro Lever Belt', href: '/products/titan-13mm-pro-lever-belt', primary: false },
        ],
        bench: [
            { label: 'Titan Hex Pro Dumbbells', href: '/products/titan-hex-pro-rubber-dumbbells', primary: true },
            { label: 'Calibrated Bumper Plates', href: '/products/calibrated-olympic-bumper-plates', primary: false },
        ],
        ohp: [
            { label: 'Titan 13mm Pro Lever Belt', href: '/products/titan-13mm-pro-lever-belt', primary: true },
            { label: 'Competition Cast Kettlebell', href: '/products/competition-cast-iron-kettlebell', primary: false },
        ],
    };

    const computeOnerm = () => {
        const lift = getOnerm('lift') || 'squat';
        const weight = Math.max(1, Number(getOnerm('weight')) || 100);
        const unit = getOnerm('unit') || 'kg';
        const reps = Math.max(1, Math.min(15, Math.round(Number(getOnerm('reps')) || 5)));

        const oneRm = reps === 1 ? weight : weight * (1 + reps / 30);
        const roundLoad = (v) => Math.round(v * 2) / 2;

        setOnermOut('max', roundLoad(oneRm).toString());
        setOnermOut('unit', unit.toUpperCase());
        setOnermOut('hypertrophy', `${roundLoad(oneRm * 0.75)} ${unit}`);
        setOnermOut('strength', `${roundLoad(oneRm * 0.85)} ${unit}`);
        setOnermOut('peak', `${roundLoad(oneRm * 0.92)} ${unit}`);

        if (tableEl) {
            const pcts = [
                { p: 0.95, r: '1–2 reps' },
                { p: 0.90, r: '3 reps' },
                { p: 0.85, r: '4–5 reps' },
                { p: 0.80, r: '6–7 reps' },
                { p: 0.75, r: '8–10 reps' },
                { p: 0.70, r: '10–12 reps' },
            ];
            tableEl.innerHTML = pcts.map((row) => `
                <div class="rounded-lg border border-white/10 bg-obsidian/70 px-3 py-2 flex items-center justify-between gap-2">
                    <span class="text-gold font-semibold">${Math.round(row.p * 100)}%</span>
                    <span class="text-ivory font-mono font-bold">${roundLoad(oneRm * row.p)} ${unit}</span>
                    <span class="text-stone text-[11px]">${row.r}</span>
                </div>
            `).join('');
        }

        if (recsEl) {
            const recs = liftGearMap[lift] || liftGearMap.squat;
            recsEl.innerHTML = recs.map((item) => `
                <a href="${item.href}" class="${item.primary
                    ? 'px-3.5 py-2 rounded-lg border border-gold/35 bg-gold/10 text-xs font-semibold text-gold-bright hover:bg-gold hover:text-obsidian transition'
                    : 'px-3.5 py-2 rounded-lg border border-white/15 bg-charcoal text-xs font-semibold text-ivory hover:border-gold/60 transition'
                }">${item.label} &rarr;</a>
            `).join('');
        }
    };

    onermInputs.forEach((el) => {
        el.addEventListener('input', computeOnerm);
        el.addEventListener('change', computeOnerm);
    });
    computeOnerm();
}
