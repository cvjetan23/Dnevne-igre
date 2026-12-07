<?php
defined('ABSPATH') || exit;
return json_decode(<<<'PUZZLE_JSON'
{
  "schema": 1,
  "id": "alhemicareva-tajna",
  "version": 3,
  "title": {
    "sr": "Relikvijar dva neba",
    "en": "The two-sky reliquary"
  },
  "story": {
    "sr": "Dva prstena imaju po jedan prorez. Kada se prorezi poklope, sigurnosna pločica može da sklizne.",
    "en": "Two rings each have a slot. When the slots align, the safety plate can slide."
  },
  "hint": {
    "sr": "Mesečev prsten traži prvu, a sunčev drugu oznaku. Prati oba useka.",
    "en": "The moon ring needs the first mark, the sun ring the second. Follow both notches."
  },
  "artifact": {
    "sr": "Iskra u kristalu",
    "en": "Crystal Spark"
  },
  "difficulty": "hard",
  "material": "brass",
  "parts": [
    {
      "id": "moon",
      "label": {
        "sr": "Mesečev prsten",
        "en": "Moon ring"
      },
      "type": "rotator",
      "max": 3,
      "initial": 0,
      "position": [
        0,
        0.15,
        0
      ],
      "size": [
        3.25,
        0.12,
        2.8
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {}
        },
        {
          "id": "1-to-0",
          "from": 1,
          "to": 0,
          "requires": {}
        },
        {
          "id": "1-to-2",
          "from": 1,
          "to": 2,
          "requires": {}
        },
        {
          "id": "2-to-1",
          "from": 2,
          "to": 1,
          "requires": {}
        },
        {
          "id": "2-to-3",
          "from": 2,
          "to": 3,
          "requires": {}
        },
        {
          "id": "3-to-2",
          "from": 3,
          "to": 2,
          "requires": {}
        }
      ],
      "appearance": "ring",
      "visual": {
        "face": "top",
        "mark": "☾",
        "motion": {
          "mode": "rotate",
          "axis": "y",
          "travel": 4.71238898038469
        }
      }
    },
    {
      "id": "sun",
      "label": {
        "sr": "Sunčev prsten",
        "en": "Sun ring"
      },
      "type": "rotator",
      "max": 3,
      "initial": 0,
      "position": [
        0,
        0.44,
        0
      ],
      "size": [
        3.2,
        0.12,
        2.6
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {}
        },
        {
          "id": "1-to-0",
          "from": 1,
          "to": 0,
          "requires": {}
        },
        {
          "id": "1-to-2",
          "from": 1,
          "to": 2,
          "requires": {}
        },
        {
          "id": "2-to-1",
          "from": 2,
          "to": 1,
          "requires": {}
        },
        {
          "id": "2-to-3",
          "from": 2,
          "to": 3,
          "requires": {}
        },
        {
          "id": "3-to-2",
          "from": 3,
          "to": 2,
          "requires": {}
        }
      ],
      "appearance": "ring",
      "visual": {
        "face": "top",
        "mark": "☉",
        "motion": {
          "mode": "rotate",
          "axis": "y",
          "travel": 4.71238898038469
        }
      }
    },
    {
      "id": "plate",
      "label": {
        "sr": "Klizna sigurnosna pločica",
        "en": "Sliding safety plate"
      },
      "type": "slider",
      "max": 1,
      "initial": 0,
      "position": [
        0,
        0.87,
        0.2
      ],
      "size": [
        0.8,
        0.55,
        0.12
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {
            "moon": 1,
            "sun": 2
          }
        },
        {
          "id": "1-to-0",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ],
      "appearance": "panel",
      "visual": {
        "face": "top",
        "mark": "",
        "motion": {
          "mode": "translate",
          "axis": "z",
          "travel": 0.65
        }
      }
    },
    {
      "id": "safety",
      "label": {
        "sr": "Klin dvostrukog dna",
        "en": "False-bottom pin"
      },
      "type": "button",
      "max": 1,
      "initial": 0,
      "position": [
        0,
        0.88,
        0.2
      ],
      "size": [
        0.24,
        0.24,
        0.13
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {}
        }
      ],
      "appearance": "mechanism",
      "visual": {
        "face": "top",
        "mark": "",
        "motion": {
          "mode": "translate",
          "axis": "y",
          "travel": -0.12
        }
      },
      "reveal": {
        "plate": 1
      }
    },
    {
      "id": "lid",
      "label": {
        "sr": "Podizna šestougaona komora",
        "en": "Lifting hexagonal chamber"
      },
      "type": "slider",
      "max": 1,
      "initial": 0,
      "position": [
        0,
        0.75,
        0
      ],
      "size": [
        2.4,
        0.15,
        2.4
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {
            "safety": 1
          }
        },
        {
          "id": "1-to-0",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ],
      "appearance": "cap",
      "visual": {
        "face": "front",
        "mark": "",
        "motion": {
          "mode": "translate",
          "axis": "y",
          "travel": 1.35
        }
      }
    }
  ],
  "win": {
    "lid": 1
  },
  "author": "Đorđe Cvjetan",
  "license": "Original procedural content; project license",
  "sources": [
    "Original procedural design; principles researched, no third-party model or drawing copied."
  ],
  "reviewed_on": "2026-12-07",
  "fiction": true,
  "practice": false,
  "inscription": {
    "sr": "Gravure i useci pripadaju istom mehanizmu.",
    "en": "The engravings and notches belong to the same mechanism."
  },
  "construction": {
    "shape": "reliquary",
    "finish": "ivory",
    "treasure": "star",
    "marks": [
      "☾ → ☉",
      "Ⅰ  ·  Ⅱ"
    ]
  },
  "interlocks": [
    {
      "when": {
        "plate": 1
      },
      "requires": {
        "moon": 1,
        "sun": 2
      }
    },
    {
      "when": {
        "lid": 1
      },
      "requires": {
        "safety": 1
      }
    }
  ],
  "channels": []
}
PUZZLE_JSON
,true);
