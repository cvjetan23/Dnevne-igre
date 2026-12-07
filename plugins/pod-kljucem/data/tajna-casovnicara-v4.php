<?php
defined('ABSPATH') || exit;
return json_decode(<<<'PUZZLE_JSON'
{
  "schema": 1,
  "id": "tajna-casovnicara",
  "version": 4,
  "title": {
    "sr": "Astrolab časovničara",
    "en": "The clockmaker’s astrolabe"
  },
  "story": {
    "sr": "Zupčanik i letva pomeraju breg koji spušta zaporni klin. Ispod pločice nalazi se dugme osigurača blende.",
    "en": "The gear and rack move a cam that lowers the retaining pin. A cover conceals the iris safety button."
  },
  "hint": {
    "sr": "Prati zupčastu letvu i breg koji spušta klin ispod pločice.",
    "en": "Follow the toothed rack and the cam that lowers the pin below the cover."
  },
  "artifact": {
    "sr": "Majstorski kompas",
    "en": "Maker’s compass"
  },
  "difficulty": "medium",
  "material": "brass",
  "parts": [
    {
      "id": "gear",
      "label": {
        "sr": "Pogonski zupčanik",
        "en": "Drive gear"
      },
      "type": "rotator",
      "max": 3,
      "initial": 0,
      "position": [
        -0.55,
        0.12,
        1.56
      ],
      "size": [
        0.67,
        0.67,
        0.15
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {},
          "effects": {
            "rack": 1
          }
        },
        {
          "id": "1-to-0",
          "from": 1,
          "to": 0,
          "requires": {},
          "effects": {
            "rack": 0
          }
        },
        {
          "id": "1-to-2",
          "from": 1,
          "to": 2,
          "requires": {},
          "effects": {
            "rack": 2
          }
        },
        {
          "id": "2-to-1",
          "from": 2,
          "to": 1,
          "requires": {},
          "effects": {
            "rack": 1
          }
        },
        {
          "id": "2-to-3",
          "from": 2,
          "to": 3,
          "requires": {},
          "effects": {
            "rack": 3
          }
        },
        {
          "id": "3-to-2",
          "from": 3,
          "to": 2,
          "requires": {},
          "effects": {
            "rack": 2
          }
        }
      ],
      "appearance": "gear",
      "visual": {
        "face": "front",
        "mark": "☉",
        "motion": {
          "mode": "rotate",
          "axis": "z",
          "travel": 1.8
        }
      }
    },
    {
      "id": "rack",
      "label": {
        "sr": "Zupčasta letva",
        "en": "Toothed rack"
      },
      "type": "slider",
      "max": 3,
      "initial": 0,
      "position": [
        -0.15,
        -0.3,
        1.56
      ],
      "size": [
        2.1,
        0.15,
        0.13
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
      "appearance": "rack",
      "visual": {
        "face": "front",
        "motion": {
          "mode": "translate",
          "axis": "x",
          "travel": 0.54
        }
      }
    },
    {
      "id": "plate",
      "label": {
        "sr": "Poklopac osigurača",
        "en": "Safety cover"
      },
      "type": "slider",
      "max": 1,
      "initial": 0,
      "position": [
        0.6,
        0.33,
        1.56
      ],
      "size": [
        0.45,
        0.42,
        0.1
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {
            "rack": 3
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
        "face": "front",
        "motion": {
          "mode": "translate",
          "axis": "x",
          "travel": 0.45
        }
      }
    },
    {
      "id": "safety",
      "label": {
        "sr": "Opružni osigurač",
        "en": "Spring safety"
      },
      "type": "button",
      "max": 1,
      "initial": 0,
      "position": [
        0.6,
        0.33,
        1.44
      ],
      "size": [
        0.25,
        0.25,
        0.15
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {
            "plate": 1
          }
        }
      ],
      "appearance": "mechanism",
      "visual": {
        "face": "front",
        "motion": {
          "mode": "translate",
          "axis": "z",
          "travel": -0.1
        }
      }
    },
    {
      "id": "lid",
      "label": {
        "sr": "Prsten šestolisne blende",
        "en": "Six-leaf iris ring"
      },
      "type": "rotator",
      "max": 1,
      "initial": 0,
      "position": [
        0,
        0.84,
        0
      ],
      "size": [
        2.65,
        0.12,
        2.65
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {
            "safety": 1,
            "rack": 3
          }
        },
        {
          "id": "1-to-0",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ],
      "appearance": "iris",
      "visual": {
        "face": "front",
        "motion": {
          "mode": "rotate",
          "axis": "y",
          "travel": -0.8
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
    "sr": "Prati vođice, oslonce i mesta na kojima se delovi dodiruju.",
    "en": "Follow the guides, supports and points where the parts meet."
  },
  "construction": {
    "shape": "astrolabe",
    "finish": "copper",
    "treasure": "compass",
    "marks": [
      "☉  ·  Ⅲ",
      "⌁  →  ◉"
    ],
    "assembly": "linked-v1"
  },
  "interlocks": [
    {
      "when": {
        "gear": 0
      },
      "requires": {
        "rack": 0
      }
    },
    {
      "when": {
        "gear": 1
      },
      "requires": {
        "rack": 1
      }
    },
    {
      "when": {
        "gear": 2
      },
      "requires": {
        "rack": 2
      }
    },
    {
      "when": {
        "gear": 3
      },
      "requires": {
        "rack": 3
      }
    },
    {
      "when": {
        "plate": 1
      },
      "requires": {
        "rack": 3
      }
    },
    {
      "when": {
        "lid": 1
      },
      "requires": {
        "safety": 1,
        "rack": 3
      }
    }
  ],
  "channels": []
}
PUZZLE_JSON
,true);
