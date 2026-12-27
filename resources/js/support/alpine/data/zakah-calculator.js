const positiveNumber = (value) => {
    const number = Number(value);

    return Number.isFinite(number) && number > 0 ? number : 0;
};

const wholeNumber = (value) => Math.floor(positiveNumber(value));

const greatestCommonDivisor = (first, second) =>
    second === 0 ? first : greatestCommonDivisor(second, first % second);

const bestLivestockCombination = (total, smallerUnit, largerUnit) => {
    let best = { smaller: 0, larger: 0, covered: 0, animals: 0 };
    const maximumSmallerGroups = largerUnit / greatestCommonDivisor(smallerUnit, largerUnit) - 1;
    const lastSmallerGroup = Math.min(Math.floor(total / smallerUnit), maximumSmallerGroups);

    for (let smaller = 0; smaller <= lastSmallerGroup; smaller += 1) {
        const remaining = total - smaller * smallerUnit;
        const larger = Math.floor(remaining / largerUnit);
        const covered = smaller * smallerUnit + larger * largerUnit;
        const animals = smaller + larger;

        if (covered > best.covered || (covered === best.covered && animals < best.animals)) {
            best = { smaller, larger, covered, animals };
        }
    }

    return best;
};

document.addEventListener('alpine:init', () => {
    window.Alpine.data('zakahCalculator', (config = {}) => ({
        category: 'wealth',
        useWesternNumerals: config.useWesternNumerals === true,
        currencyLabel: '',
        labels: config.labels ?? {},
        money: {
            goldGrams: '',
            goldPrice: '',
            silverGrams: '',
            silverPrice: '',
            cash: '',
            trade: '',
            nisabBasis: 'silver',
            hawlElapsed: false,
        },
        crops: {
            kilograms: '',
            nisabKilograms: 612,
            irrigation: 'rain',
        },
        livestock: {
            camels: '',
            cattle: '',
            sheep: '',
            hawlElapsed: false,
            freeGrazing: false,
        },
        fitra: {
            people: 1,
            saaPrice: '',
        },
        minerals: {
            value: '',
            silverPrice: '',
        },
        rikaz: {
            value: '',
        },

        get categories() {
            return [
                { key: 'wealth', label: this.labels.wealth },
                { key: 'crops', label: this.labels.crops },
                { key: 'livestock', label: this.labels.livestock },
                { key: 'fitra', label: this.labels.fitra },
                { key: 'minerals', label: this.labels.minerals },
                { key: 'rikaz', label: this.labels.rikaz },
            ];
        },

        get goldValue() {
            return positiveNumber(this.money.goldGrams) * positiveNumber(this.money.goldPrice);
        },

        get silverValue() {
            return positiveNumber(this.money.silverGrams) * positiveNumber(this.money.silverPrice);
        },

        get totalWealth() {
            return (
                this.goldValue +
                this.silverValue +
                positiveNumber(this.money.cash) +
                positiveNumber(this.money.trade)
            );
        },

        get wealthNisab() {
            return this.money.nisabBasis === 'gold'
                ? 85 * positiveNumber(this.money.goldPrice)
                : 595 * positiveNumber(this.money.silverPrice);
        },

        get wealthZakah() {
            return this.money.hawlElapsed &&
                this.wealthNisab > 0 &&
                this.totalWealth >= this.wealthNisab
                ? this.totalWealth * 0.025
                : 0;
        },

        get cropRate() {
            return this.crops.irrigation === 'rain' ? 0.1 : 0.05;
        },

        get cropZakah() {
            const harvest = positiveNumber(this.crops.kilograms);
            const nisab = positiveNumber(this.crops.nisabKilograms);

            return nisab > 0 && harvest >= nisab ? harvest * this.cropRate : 0;
        },

        get livestockEligible() {
            return this.livestock.hawlElapsed && this.livestock.freeGrazing;
        },

        get camelSchedule() {
            const total = wholeNumber(this.livestock.camels);

            if (!this.livestockEligible || total < 5) {
                return [];
            }

            if (total <= 24) {
                const sheep = Math.floor(total / 5);

                return [
                    {
                        count: sheep,
                        label: sheep === 1 ? this.labels.sheep : this.labels.sheepPlural,
                    },
                ];
            }

            if (total <= 35) return [{ count: 1, label: this.labels.camelBintMakhad }];
            if (total <= 45) return [{ count: 1, label: this.labels.camelBintLabun }];
            if (total <= 60) return [{ count: 1, label: this.labels.camelHiqqa }];
            if (total <= 75) return [{ count: 1, label: this.labels.camelJadha }];
            if (total <= 90) return [{ count: 2, label: this.labels.camelBintLabunPlural }];
            if (total <= 120) return [{ count: 2, label: this.labels.camelHiqqaPlural }];

            const combination = bestLivestockCombination(total, 40, 50);
            const schedule = [];

            if (combination.smaller > 0) {
                schedule.push({
                    count: combination.smaller,
                    label: this.labels.camelBintLabunPlural,
                });
            }

            if (combination.larger > 0) {
                schedule.push({ count: combination.larger, label: this.labels.camelHiqqaPlural });
            }

            return schedule;
        },

        get cattleSchedule() {
            const total = wholeNumber(this.livestock.cattle);

            if (!this.livestockEligible || total < 30) {
                return [];
            }

            const combination = bestLivestockCombination(total, 30, 40);
            const schedule = [];

            if (combination.smaller > 0) {
                schedule.push({
                    count: combination.smaller,
                    label:
                        combination.smaller === 1
                            ? this.labels.cattleTabi
                            : this.labels.cattleTabiPlural,
                });
            }

            if (combination.larger > 0) {
                schedule.push({
                    count: combination.larger,
                    label:
                        combination.larger === 1
                            ? this.labels.cattleMusinna
                            : this.labels.cattleMusinnaPlural,
                });
            }

            return schedule;
        },

        get sheepSchedule() {
            const total = wholeNumber(this.livestock.sheep);

            if (!this.livestockEligible || total < 40) {
                return [];
            }

            const count =
                total <= 120 ? 1 : total <= 200 ? 2 : total <= 300 ? 3 : Math.floor(total / 100);

            return [{ count, label: count === 1 ? this.labels.sheep : this.labels.sheepPlural }];
        },

        get fitraSaa() {
            return wholeNumber(this.fitra.people);
        },

        get fitraValue() {
            return this.fitraSaa * positiveNumber(this.fitra.saaPrice);
        },

        get mineralNisab() {
            return 595 * positiveNumber(this.minerals.silverPrice);
        },

        get mineralZakah() {
            const value = positiveNumber(this.minerals.value);

            return this.mineralNisab > 0 && value >= this.mineralNisab ? value * 0.025 : 0;
        },

        get rikazZakah() {
            return positiveNumber(this.rikaz.value) * 0.2;
        },

        formatAmount(value, maximumFractionDigits = 2) {
            return new Intl.NumberFormat(this.useWesternNumerals ? 'en-US' : 'ar-SA', {
                maximumFractionDigits,
            }).format(positiveNumber(value));
        },

        formatSchedule(schedule) {
            return schedule.length > 0
                ? schedule
                      .map((item) => `${this.formatAmount(item.count, 0)} ${item.label}`)
                      .join('، ')
                : this.labels.noZakah;
        },

        reset() {
            this.category = 'wealth';
            this.currencyLabel = '';
            Object.assign(this.money, {
                goldGrams: '',
                goldPrice: '',
                silverGrams: '',
                silverPrice: '',
                cash: '',
                trade: '',
                nisabBasis: 'silver',
                hawlElapsed: false,
            });
            Object.assign(this.crops, { kilograms: '', nisabKilograms: 612, irrigation: 'rain' });
            Object.assign(this.livestock, {
                camels: '',
                cattle: '',
                sheep: '',
                hawlElapsed: false,
                freeGrazing: false,
            });
            Object.assign(this.fitra, { people: 1, saaPrice: '' });
            Object.assign(this.minerals, { value: '', silverPrice: '' });
            Object.assign(this.rikaz, { value: '' });
        },
    }));
});
