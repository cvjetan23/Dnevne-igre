<?php
defined('ABSPATH') || exit;
return json_decode(<<<'PUZZLE_JSON'
{
  "schema": 1,
  "id": "zaboravljeni-sef",
  "version": 3,
  "title": {
    "sr": "Sef sa tri ograde",
    "en": "The three-fence safe"
  },
  "story": {
    "sr": "Tri urezana točka podižu ogradu centralnog zasuna. Bočna osovina povezuje sve sigurnosne klinove.",
    "en": "Three notched wheels lift the central fence. A side shaft connects the locking bolts."
  },
  "hint": {
    "sr": "Na poleđini su tri rimske oznake, poređane kao točkovi na vratima.",
    "en": "The back has three Roman marks in the same order as the door wheels."
  },
  "artifact": {
    "sr": "Srebrni list",
    "en": "Silver Leaf"
  },
  "difficulty": "hard",
  "material": "stone",
  "parts": [
    {
      "id": "dial-a",
      "label": {
        "sr": "Levi točak",
        "en": "Left wheel"
      },
      "type": "rotator",
      "max": 5,
      "initial": 0,
      "position": [
        -0.8,
        0.18,
        1.28
      ],
      "size": [
        0.48,
        0.48,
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
        },
        {
          "id": "3-to-4",
          "from": 3,
          "to": 4,
          "requires": {}
        },
        {
          "id": "4-to-3",
          "from": 4,
          "to": 3,
          "requires": {}
        },
        {
          "id": "4-to-5",
          "from": 4,
          "to": 5,
          "requires": {}
        },
        {
          "id": "5-to-4",
          "from": 5,
          "to": 4,
          "requires": {}
        }
      ],
      "appearance": "ring",
      "visual": {
        "face": "front",
        "mark": "",
        "motion": {
          "mode": "rotate",
          "axis": "z",
          "travel": 5.235987755982989
        }
      }
    },
    {
      "id": "dial-b",
      "label": {
        "sr": "Srednji točak",
        "en": "Middle wheel"
      },
      "type": "rotator",
      "max": 5,
      "initial": 0,
      "position": [
        0,
        0.18,
        1.28
      ],
      "size": [
        0.48,
        0.48,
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
        },
        {
          "id": "3-to-4",
          "from": 3,
          "to": 4,
          "requires": {}
        },
        {
          "id": "4-to-3",
          "from": 4,
          "to": 3,
          "requires": {}
        },
        {
          "id": "4-to-5",
          "from": 4,
          "to": 5,
          "requires": {}
        },
        {
          "id": "5-to-4",
          "from": 5,
          "to": 4,
          "requires": {}
        }
      ],
      "appearance": "ring",
      "visual": {
        "face": "front",
        "mark": "",
        "motion": {
          "mode": "rotate",
          "axis": "z",
          "travel": 5.235987755982989
        }
      }
    },
    {
      "id": "dial-c",
      "label": {
        "sr": "Desni točak",
        "en": "Right wheel"
      },
      "type": "rotator",
      "max": 5,
      "initial": 0,
      "position": [
        0.8,
        0.18,
        1.28
      ],
      "size": [
        0.48,
        0.48,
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
        },
        {
          "id": "3-to-4",
          "from": 3,
          "to": 4,
          "requires": {}
        },
        {
          "id": "4-to-3",
          "from": 4,
          "to": 3,
          "requires": {}
        },
        {
          "id": "4-to-5",
          "from": 4,
          "to": 5,
          "requires": {}
        },
        {
          "id": "5-to-4",
          "from": 5,
          "to": 4,
          "requires": {}
        }
      ],
      "appearance": "ring",
      "visual": {
        "face": "front",
        "mark": "",
        "motion": {
          "mode": "rotate",
          "axis": "z",
          "travel": 5.235987755982989
        }
      }
    },
    {
      "id": "wheel",
      "label": {
        "sr": "Ručica ograde",
        "en": "Fence handle"
      },
      "type": "lever",
      "max": 1,
      "initial": 0,
      "position": [
        0,
        -0.4,
        1.3
      ],
      "size": [
        0.4,
        0.4,
        0.16
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {
            "dial-a": 2,
            "dial-b": 3,
            "dial-c": 1
          },
          "effects": {
            "bolt": 1
          }
        },
        {
          "id": "1-to-0",
          "from": 1,
          "to": 0,
          "requires": {},
          "effects": {
            "bolt": 0
          }
        }
      ],
      "appearance": "wheel",
      "visual": {
        "face": "front",
        "mark": "",
        "motion": {
          "mode": "rotate",
          "axis": "z",
          "travel": 1.35
        }
      }
    },
    {
      "id": "bolt",
      "label": {
        "sr": "Povezani sigurnosni klinovi",
        "en": "Linked locking bolts"
      },
      "type": "slider",
      "max": 1,
      "initial": 0,
      "position": [
        1.28,
        -0.32,
        1.16
      ],
      "size": [
        0.22,
        0.8,
        0.18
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
        }
      ],
      "appearance": "bolt",
      "visual": {
        "face": "front",
        "mark": "",
        "motion": {
          "mode": "translate",
          "axis": "x",
          "travel": -0.4
        }
      }
    },
    {
      "id": "lid",
      "label": {
        "sr": "Vrata komore",
        "en": "Chamber door"
      },
      "type": "hinge",
      "max": 1,
      "initial": 0,
      "position": [
        0,
        -0.22,
        1.15
      ],
      "size": [
        2.65,
        1.35,
        0.18
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {
            "bolt": 1
          }
        },
        {
          "id": "1-to-0",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ],
      "appearance": "door",
      "visual": {
        "face": "front",
        "mark": "",
        "motion": {
          "mode": "rotate",
          "axis": "y",
          "travel": -1.5,
          "pivot": [
            -1.27,
            0,
            0
          ]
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
    "shape": "vault",
    "finish": "steel",
    "treasure": "key",
    "marks": [
      "Ⅱ  ·  Ⅲ  ·  Ⅰ",
      "⌁"
    ]
  },
  "interlocks": [
    {
      "when": {
        "wheel": 0
      },
      "requires": {
        "bolt": 0
      }
    },
    {
      "when": {
        "wheel": 1
      },
      "requires": {
        "bolt": 1
      }
    },
    {
      "when": {
        "bolt": 1
      },
      "requires": {
        "dial-a": 2,
        "dial-b": 3,
        "dial-c": 1
      }
    },
    {
      "when": {
        "lid": 1
      },
      "requires": {
        "bolt": 1
      }
    }
  ],
  "channels": []
}
PUZZLE_JSON
,true);
