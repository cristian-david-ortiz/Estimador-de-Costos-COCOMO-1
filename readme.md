# Estimador de Costos de Software — Modelo COCOMO I

El **Estimador de Costos COCOMO I** es una aplicación web desarrollada en **PHP** basada en el modelo matemático propuesto por **Barry W. Boehm (1981)**.  
Permite estimar el **esfuerzo, tiempo, equipo y costo total** de un proyecto de software según su tamaño (KLOC), salario mensual promedio y los factores de costo seleccionados.

---

## 📁 Estructura del Proyecto

Cocomo/
├── index.html
├── assets/
│ └── styles.css
├── app/
│ ├── compute.php
│ ├── compare.php
│ ├── sensitivity.php
│ └── Cocomo/
│ ├── Estimator.php
│ ├── Comparator.php
│ ├── ImpactAnalyzer.php
│ ├── CostDrivers.php
│ └── Modes.php




---

## 🧠 Fundamento Teórico

El modelo **COCOMO (Constructive Cost Model)** estima el esfuerzo necesario para desarrollar un proyecto de software a partir de su tamaño en miles de líneas de código (KLOC).

**Fórmulas principales:**

\[
PM = a × (KLOC)^b × EAF
\]

\[
TDEV = c × (PM)^d
\]

\[
P = \frac{PM}{TDEV}
\]

\[
COSTO = PM × SalarioMensual
\]

El esfuerzo (PM) representa persona-meses, por lo que el costo se obtiene multiplicando directamente por el salario mensual promedio.

---

## ⚙️ Modos de Desarrollo

| Modo | a | b | c | d |
|------|---|---|---|---|
| Orgánico | 2.4 | 1.05 | 2.5 | 0.38 |
| Semiacoplado | 3.0 | 1.12 | 2.5 | 0.35 |
| Empotrado | 2.8 | 1.20 | 2.5 | 0.32 |

---

## 🧮 Ejemplo 1 — Modo Orgánico

**KLOC = 30**  
**Salario mensual = 1200 USD**

### Factores de costo seleccionados (9 diferentes)

| Factor | Nivel | Multiplicador |
|---------|--------|---------------|
| RELY (Fiabilidad requerida) | Bajo | 0.88 |
| DATA (Tamaño de base de datos) | Nominal | 1.00 |
| CPLX (Complejidad del producto) | Bajo | 0.85 |
| TIME (Restricciones de tiempo) | Nominal | 1.00 |
| STOR (Restricciones de almacenamiento) | Nominal | 1.00 |
| ACAP (Capacidad del analista) | Alto | 0.86 |
| PCAP (Capacidad del programador) | Alto | 0.90 |
| AEXP (Experiencia en aplicación) | Nominal | 1.00 |
| VEXP (Experiencia en lenguaje) | Nominal | 1.00 |

**EAF = 0.88 × 0.85 × 0.86 × 0.90 = 0.58 (aprox)**

**Cálculos:**
PM = 2.4 × 30^1.05 × 0.58 = 46.6
TDEV = 2.5 × 46.6^0.38 = 11.5 meses
P = 46.6 / 11.5 = 4.05 personas
COSTO = 46.6 × 1200 = 55,920 USD


**Justificación:**  
Proyecto pequeño con equipo experimentado y baja complejidad.  
Ejemplo: sistema interno de inventario.

---

## 🧮 Ejemplo 2 — Modo Semiacoplado

**KLOC = 100**  
**Salario mensual = 1500 USD**

### Factores de costo seleccionados (9 diferentes)

| Factor | Nivel | Multiplicador |
|---------|--------|---------------|
| RELY | Alto | 1.15 |
| DATA | Alto | 1.08 |
| CPLX | Nominal | 1.00 |
| TIME | Alto | 1.11 |
| STOR | Nominal | 1.00 |
| ACAP | Nominal | 1.00 |
| PCAP | Nominal | 1.00 |
| AEXP | Alto | 0.91 |
| VEXP | Nominal | 1.00 |

**EAF = 1.15 × 1.08 × 1.11 × 0.91 = 1.26 (aprox)**

**Cálculos:**
PM = 3.0 × 100^1.12 × 1.26 = 478.4
TDEV = 2.5 × 478.4^0.35 = 24.4 meses
P = 478.4 / 24.4 = 19.6 personas
COSTO = 478.4 × 1500 = 717,600 USD


**Justificación:**  
Proyecto de tamaño medio, con mayor fiabilidad y restricciones temporales.  
Ejemplo: portal institucional o sistema de reservas.

---

## 🧮 Ejemplo 3 — Modo Empotrado

**KLOC = 300**  
**Salario mensual = 2000 USD**

### Factores de costo seleccionados (9 diferentes)

| Factor | Nivel | Multiplicador |
|---------|--------|---------------|
| RELY | Muy alto | 1.40 |
| DATA | Muy alto | 1.16 |
| CPLX | Muy alto | 1.30 |
| TIME | Alto | 1.11 |
| STOR | Alto | 1.06 |
| ACAP | Nominal | 1.00 |
| PCAP | Nominal | 1.00 |
| AEXP | Nominal | 1.00 |
| VEXP | Bajo | 1.10 |

**EAF = 1.40 × 1.16 × 1.30 × 1.11 × 1.06 × 1.10 = 2.60 (aprox)**

**Cálculos:**
PM = 2.8 × 300^1.20 × 2.60 = 4360.8
TDEV = 2.5 × 4360.8^0.32 = 36.5 meses
P = 4360.8 / 36.5 = 119.4 personas
COSTO = 4360.8 × 2000 = 8,721,600 USD


**Justificación:**  
Proyecto empotrado de alta criticidad.  
Ejemplo: software médico o sistema de control industrial.  
Altos requisitos de fiabilidad y complejidad aumentan significativamente el EAF y el costo total.

---

