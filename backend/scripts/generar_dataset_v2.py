import pandas as pd
import numpy as np
import pickle
from sklearn.tree import DecisionTreeClassifier
from sklearn.model_selection import train_test_split
from sklearn.metrics import accuracy_score

np.random.seed(42)

# ============================================================
# PERFILES DE EQUIPOS basados en tablas reales
# ============================================================
equipos_perfil = {
    "Bolivar":                 {"pos": 1.7, "gf_prom": 2.58, "gc_prom": 0.93, "estilo": "posesion"},
    "The Strongest":           {"pos": 2.0, "gf_prom": 2.53, "gc_prom": 1.57, "estilo": "presion_alta"},
    "Always Ready":            {"pos": 2.5, "gf_prom": 3.03, "gc_prom": 1.13, "estilo": "ofensivo"},
    "GV San Jose":             {"pos": 3.5, "gf_prom": 2.07, "gc_prom": 1.80, "estilo": "contraataque"},
    "Aurora":                  {"pos": 4.5, "gf_prom": 1.73, "gc_prom": 1.57, "estilo": "bloque_medio"},
    "Nacional Potosi":         {"pos": 5.5, "gf_prom": 1.87, "gc_prom": 1.93, "estilo": "presion_alta"},
    "Blooming":                {"pos": 6.0, "gf_prom": 1.80, "gc_prom": 1.83, "estilo": "posesion"},
    "San Antonio Bulo Bulo":   {"pos": 6.5, "gf_prom": 2.07, "gc_prom": 2.03, "estilo": "directo"},
    "Jorge Wilstermann":       {"pos": 8.5, "gf_prom": 1.57, "gc_prom": 1.47, "estilo": "bloque_medio"},
    "Independiente Petrolero": {"pos": 9.0, "gf_prom": 1.87, "gc_prom": 2.27, "estilo": "presion_alta"},
    "Real Tomayapo":           {"pos": 9.0, "gf_prom": 1.53, "gc_prom": 1.87, "estilo": "directo"},
    "Oriente Petrolero":       {"pos": 10.5, "gf_prom": 1.80, "gc_prom": 2.37, "estilo": "posesion"},
    "Guabira":                 {"pos": 11.0, "gf_prom": 2.00, "gc_prom": 2.43, "estilo": "directo"},
    "Universitario de Vinto":  {"pos": 12.5, "gf_prom": 1.13, "gc_prom": 2.23, "estilo": "bloque_medio"},
    "Royal Pari":              {"pos": 13.5, "gf_prom": 1.13, "gc_prom": 1.70, "estilo": "bloque_medio"},
    "Real Oruro":              {"pos": 13.0, "gf_prom": 2.00, "gc_prom": 2.20, "estilo": "directo"},
    "ABB":                     {"pos": 14.5, "gf_prom": 1.10, "gc_prom": 2.13, "estilo": "bloque_medio"},
    "Real Santa Cruz":         {"pos": 15.5, "gf_prom": 1.27, "gc_prom": 2.93, "estilo": "directo"},
}

# Formaciones por estilo de juego
formaciones_por_estilo = {
    "posesion":    ["4-3-3", "4-2-3-1", "3-4-3"],
    "presion_alta":["4-3-3", "4-4-2", "3-5-2"],
    "ofensivo":    ["4-3-3", "4-2-4", "3-4-3"],
    "contraataque":["4-4-2", "4-5-1", "5-4-1"],
    "bloque_medio":["4-4-2", "5-3-2", "4-5-1"],
    "directo":     ["4-4-2", "5-3-2", "4-3-3"],
}

def generar_estadisticas(equipo, perfil, es_local):
    """Genera estadísticas de UN equipo en un partido"""
    p = perfil[equipo]
    ventaja = 1.15 if es_local else 1.0

    # Posesión base según estilo
    base_pos = 55 if p["estilo"] in ["posesion", "ofensivo"] else 47
    base_pos += (18 - p["pos"]) * 0.8
    base_pos *= ventaja
    posesion = round(np.clip(np.random.normal(base_pos, 5), 30, 72))

    tiros_totales     = max(3, int(np.random.normal(13 + (18 - p["pos"]) * 0.4 * ventaja, 3)))
    tiros_a_puerta    = max(1, int(tiros_totales * np.random.uniform(0.30, 0.55)))
    pases_totales     = max(150, int(np.random.normal(350 + posesion * 2, 45)))
    pases_completados = max(100, int(pases_totales * np.random.uniform(0.68, 0.90)))
    corners           = max(0, int(np.random.normal(5 + (18 - p["pos"]) * 0.15, 2)))
    faltas            = max(4, int(np.random.normal(13 - (18 - p["pos"]) * 0.2, 3)))
    tarjetas_amarillas= max(0, int(np.random.normal(1.8, 0.9)))
    tarjetas_rojas    = 1 if np.random.random() < 0.07 else 0
    fueras_de_juego   = max(0, int(np.random.normal(2.5 + (18 - p["pos"]) * 0.1, 1.2)))
    formacion         = np.random.choice(formaciones_por_estilo[p["estilo"]])

    return {
        "tiros_totales":      tiros_totales,
        "tiros_a_puerta":     tiros_a_puerta,
        "posesion_pct":       posesion,
        "pases_totales":      pases_totales,
        "pases_completados":  pases_completados,
        "corners":            corners,
        "faltas":             faltas,
        "tarjetas_amarillas": tarjetas_amarillas,
        "tarjetas_rojas":     tarjetas_rojas,
        "fueras_de_juego":    fueras_de_juego,
        "es_local":           int(es_local),
        "formacion":          formacion,
        "estilo":             p["estilo"],
    }

def generar_partido(local, visitante, perfil, torneo):
    p_l = perfil[local]
    p_v = perfil[visitante]

    stats_l = generar_estadisticas(local,    perfil, es_local=True)
    stats_v = generar_estadisticas(visitante, perfil, es_local=False)

    # Ajustar posesión para que sumen 100
    total = stats_l["posesion_pct"] + stats_v["posesion_pct"]
    stats_l["posesion_pct"] = round(stats_l["posesion_pct"] / total * 100)
    stats_v["posesion_pct"] = 100 - stats_l["posesion_pct"]

    # Goles
    lambda_l = (p_l["gf_prom"] * 1.15 + p_v["gc_prom"]) / 2
    lambda_v = (p_v["gf_prom"] + p_l["gc_prom"] * 1.15) / 2
    diff = (p_v["pos"] - p_l["pos"]) * 0.08
    goles_l = int(np.random.poisson(max(0.3, lambda_l + diff)))
    goles_v = int(np.random.poisson(max(0.3, lambda_v - diff)))

    if goles_l > goles_v:
        resultado = "Victoria_Local"
    elif goles_l < goles_v:
        resultado = "Victoria_Visitante"
    else:
        resultado = "Empate"

    return {
        "torneo":                      torneo,
        "equipo_local":                local,
        "equipo_visitante":            visitante,
        # Stats local
        "tiros_totales_local":         stats_l["tiros_totales"],
        "tiros_a_puerta_local":        stats_l["tiros_a_puerta"],
        "goles_local":                 goles_l,
        "corners_local":               stats_l["corners"],
        "posesion_pct_local":          stats_l["posesion_pct"],
        "pases_totales_local":         stats_l["pases_totales"],
        "pases_completados_local":     stats_l["pases_completados"],
        "faltas_local":                stats_l["faltas"],
        "tarjetas_amarillas_local":    stats_l["tarjetas_amarillas"],
        "tarjetas_rojas_local":        stats_l["tarjetas_rojas"],
        "fueras_de_juego_local":       stats_l["fueras_de_juego"],
        "es_local_local":              1,
        "formacion_local":             stats_l["formacion"],
        "estilo_local":                stats_l["estilo"],
        # Stats visitante
        "tiros_totales_visitante":     stats_v["tiros_totales"],
        "tiros_a_puerta_visitante":    stats_v["tiros_a_puerta"],
        "goles_visitante":             goles_v,
        "corners_visitante":           stats_v["corners"],
        "posesion_pct_visitante":      stats_v["posesion_pct"],
        "pases_totales_visitante":     stats_v["pases_totales"],
        "pases_completados_visitante": stats_v["pases_completados"],
        "faltas_visitante":            stats_v["faltas"],
        "tarjetas_amarillas_visitante":stats_v["tarjetas_amarillas"],
        "tarjetas_rojas_visitante":    stats_v["tarjetas_rojas"],
        "fueras_de_juego_visitante":   stats_v["fueras_de_juego"],
        "es_local_visitante":          0,
        "formacion_visitante":         stats_v["formacion"],
        "estilo_visitante":            stats_v["estilo"],
        # Resultado
        "resultado":                   resultado,
    }

# ============================================================
# GENERAR PARTIDOS
# ============================================================
torneos = {
    "Apertura_2024": [
        "The Strongest", "San Antonio Bulo Bulo", "Real Tomayapo", "Real Santa Cruz",
        "Aurora", "Nacional Potosi", "Blooming", "Royal Pari",
        "Universitario de Vinto", "Independiente Petrolero", "Guabira", "Always Ready",
        "Bolivar", "GV San Jose", "Oriente Petrolero", "Jorge Wilstermann"
    ],
    "Clausura_2025": [
        "Bolivar", "The Strongest", "GV San Jose", "Aurora", "Always Ready",
        "Nacional Potosi", "Blooming", "Jorge Wilstermann", "Real Tomayapo",
        "Independiente Petrolero", "Oriente Petrolero", "Universitario de Vinto",
        "San Antonio Bulo Bulo", "Guabira", "Royal Pari", "Real Santa Cruz"
    ],
    "Apertura_2025": [
        "Always Ready", "Bolivar", "The Strongest", "San Antonio Bulo Bulo",
        "Blooming", "Independiente Petrolero", "Nacional Potosi", "Guabira",
        "GV San Jose", "Aurora", "Real Tomayapo", "Oriente Petrolero",
        "Real Oruro", "Universitario de Vinto", "ABB", "Jorge Wilstermann"
    ]
}

partidos = []
for torneo, equipos in torneos.items():
    validos = [e for e in equipos if e in equipos_perfil]
    for i, local in enumerate(validos):
        for j, visitante in enumerate(validos):
            if i != j:
                partidos.append(generar_partido(local, visitante, equipos_perfil, torneo))

df = pd.DataFrame(partidos)
print(f"✅ Dataset generado: {len(df)} partidos")
print(f"   Torneos: {df['torneo'].value_counts().to_dict()}")
print(f"   Resultados: {df['resultado'].value_counts().to_dict()}")
print(f"\n📋 Columnas ({len(df.columns)}):")
for c in df.columns:
    print(f"   - {c}")

df.to_csv("data/dataset_liga_boliviana_v2.csv", index=False)
print("\n✅ Dataset guardado: dataset_liga_boliviana_v2.csv")

# ============================================================
# ÁRBOL DE DECISIONES
# ============================================================
features = [
    "tiros_totales_visitante", "tiros_a_puerta_visitante",
    "posesion_pct_visitante", "pases_totales_visitante",
    "pases_completados_visitante", "faltas_visitante",
    "tarjetas_amarillas_visitante", "tarjetas_rojas_visitante",
    "fueras_de_juego_visitante", "es_local_visitante", "corners_visitante",
]

X = df[features]
y = df["estilo_visitante"]

X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=0.2, random_state=42, stratify=y)

arbol = DecisionTreeClassifier(max_depth=5, min_samples_split=10, min_samples_leaf=5, random_state=42)
arbol.fit(X_train, y_train)

acc = accuracy_score(y_test, arbol.predict(X_test))
print(f"\n✅ Árbol de decisiones entrenado — Accuracy: {acc:.2%}")
print(f"   Clases: {list(arbol.classes_)}")

with open("data/arbol_decisiones_v2.pkl", "wb") as f:
    pickle.dump(arbol, f)
print("✅ Modelo guardado: arbol_decisiones_v2.pkl")
