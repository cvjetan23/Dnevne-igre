<?php
defined('ABSPATH') || exit;
return json_decode(<<<'PUZZLE_JSON'
{
  "schema": 1,
  "id": "alhemicareva-tajna",
  "version": 4,
  "title": {
    "sr": "Relikvijar dva neba",
    "en": "The two-sky reliquary"
  },
  "story": {
    "sr": "Dva prstena imaju po jedan prorez. Kada se prorezi poklope, sigurnosna pločica može da sklizne.",
    "en": "Two rings each have a slot. When the slots align, the safety plate can slide."
  },
  "hint": {
    "sr": "Na oba obruča pronađi prorez i poravnaj ga sa zubima prednje viljuške.",
    "en": "Find the slot in each collar and align both with the teeth of the front fork."
  },
  "artifact": {
    "sr": "Mesingani amblem",
    "en": "Brass emblem"
  },
  "difficulty": "hard",
  "material": "wood",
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
        0.85,
        1.35
      ],
      "size": [
        0.55,
        0.22,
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
        "motion": {
          "mode": "translate",
          "axis": "z",
          "travel": 0.3
        }
      }
    },
    {
      "id": "safety",
      "label": {
        "sr": "Osigurač poklopca",
        "en": "Lid safety"
      },
      "type": "button",
      "max": 1,
      "initial": 0,
      "position": [
        0,
        0.66,
        1.35
      ],
      "size": [
        0.22,
        0.22,
        0.12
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
        "face": "top",
        "motion": {
          "mode": "translate",
          "axis": "y",
          "travel": -0.16
        }
      }
    },
    {
      "id": "lid",
      "label": {
        "sr": "Poklopac na teleskopskim vođicama",
        "en": "Lid on telescopic guides"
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
    "sr": "Prati vođice, oslonce i mesta na kojima se delovi dodiruju.",
    "en": "Follow the guides, supports and points where the parts meet."
  },
  "construction": {
    "shape": "reliquary",
    "finish": "ivory",
    "treasure": "star",
    "marks": [
      "☾ → ☉",
      "Ⅰ  ·  Ⅱ"
    ],
    "assembly": "linked-v1"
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
